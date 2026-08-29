<?php

namespace App\Services;

use App\Enums\InventoryStatus;
use App\Enums\StockMovementType;
use App\Models\Inventory;
use App\Models\InventoryItem;
use App\Models\Product;
use App\Models\StockMovement;
use DomainException;
use Illuminate\Support\Facades\DB;
use Throwable;

class InventoryService
{
    /**
     * Yangi inventarizatsiya yaratadi va faol mahsulotlar
     * qoldig‘ining boshlang‘ich nusxasini saqlaydi.
     *
     * @throws Throwable
     */
    public function create(
        array $data,
        int $userId
    ): Inventory {
        return DB::transaction(function () use ($data, $userId): Inventory {
            $inventory = Inventory::query()->create([
                'user_id' => $userId,
                'name' => $data['name'],
                'status' => InventoryStatus::DRAFT,
                'description' => $data['description'] ?? null,
                'completed_at' => null,
            ]);

            Product::query()
                ->active()
                ->select([
                    'id',
                    'quantity',
                ])
                ->orderBy('id')
                ->chunkById(
                    500,
                    function ($products) use ($inventory): void {
                        $now = now();

                        $items = $products
                            ->map(
                                fn (Product $product): array => [
                                    'inventory_id' => $inventory->id,
                                    'product_id' => $product->id,
                                    'system_quantity' => $product->quantity,
                                    'actual_quantity' => null,
                                    'difference' => null,
                                    'description' => null,
                                    'created_at' => $now,
                                    'updated_at' => $now,
                                ]
                            )
                            ->all();

                        if ($items !== []) {
                            $inventory->items()->insert($items);
                        }
                    }
                );

            return $inventory->loadCount('items');
        });
    }

    public function updateItem(
        Inventory $inventory,
        InventoryItem $item,
        int $actualQuantity,
        ?string $description = null
    ): InventoryItem {
        if (! $inventory->isDraft()) {
            throw new DomainException(
                'Faqat jarayondagi inventarizatsiyani o‘zgartirish mumkin.'
            );
        }

        if ($item->inventory_id !== $inventory->id) {
            throw new DomainException(
                'Mahsulot ushbu inventarizatsiyaga tegishli emas.'
            );
        }

        return DB::transaction(
            function () use (
                $item,
                $actualQuantity,
                $description
            ): InventoryItem {
                $lockedItem = InventoryItem::query()
                    ->lockForUpdate()
                    ->findOrFail($item->id);

                $lockedItem->update([
                    'actual_quantity' => $actualQuantity,
                    'difference' => (
                        $actualQuantity - $lockedItem->system_quantity
                    ),
                    'description' => $description,
                ]);

                return $lockedItem->refresh();
            }
        );
    }

    public function complete(
        Inventory $inventory,
        int $userId
    ): Inventory {
        return DB::transaction(
            function () use ($inventory, $userId): Inventory {
                $lockedInventory = Inventory::query()
                    ->lockForUpdate()
                    ->findOrFail($inventory->id);

                if (! $lockedInventory->isDraft()) {
                    throw new DomainException(
                        'Faqat jarayondagi inventarizatsiyani yakunlash mumkin.'
                    );
                }

                $items = InventoryItem::query()
                    ->where('inventory_id', $lockedInventory->id)
                    ->orderBy('id')
                    ->lockForUpdate()
                    ->get();

                if ($items->isEmpty()) {
                    throw new DomainException(
                        'Inventarizatsiyada mahsulotlar mavjud emas.'
                    );
                }

                $uncountedItemsCount = $items
                    ->whereNull('actual_quantity')
                    ->count();

                if ($uncountedItemsCount > 0) {
                    throw new DomainException(
                        "Inventarizatsiyada {$uncountedItemsCount} ta mahsulot hali sanalmagan."
                    );
                }

                foreach ($items as $item) {
                    $product = Product::query()
                        ->lockForUpdate()
                        ->findOrFail($item->product_id);

                    /*
                     * Inventarizatsiya boshlanganidan keyin mahsulot qoldig‘i
                     * kirim yoki chiqim orqali o‘zgargan bo‘lsa, eski snapshot
                     * bilan qoldiqni bosib yubormaslik uchun yakunlash to‘xtatiladi.
                     */
                    if ($product->quantity !== $item->system_quantity) {
                        throw new DomainException(
                            "{$product->name} mahsulotining qoldig‘i inventarizatsiya davomida o‘zgargan. Inventarizatsiyani yakunlab bo‘lmaydi."
                        );
                    }

                    $quantityBefore = $product->quantity;
                    $quantityAfter = (int) $item->actual_quantity;
                    $difference = $quantityAfter - $quantityBefore;

                    if ($difference === 0) {
                        continue;
                    }

                    $product->update([
                        'quantity' => $quantityAfter,
                    ]);

                    StockMovement::query()->create([
                        'product_id' => $product->id,
                        'user_id' => $userId,

                        'type' => $difference > 0
                            ? StockMovementType::IN
                            : StockMovementType::OUT,

                        'quantity' => abs($difference),
                        'quantity_before' => $quantityBefore,
                        'quantity_after' => $quantityAfter,

                        'description' => sprintf(
                            'Inventarizatsiya #%d: %s%s',
                            $lockedInventory->id,
                            $lockedInventory->name,
                            $item->description
                                ? ". Izoh: {$item->description}"
                                : ''
                        ),
                    ]);
                }

                $lockedInventory->update([
                    'status' => InventoryStatus::COMPLETED,
                    'completed_at' => now(),
                ]);

                return $lockedInventory->refresh();
            }
        );
    }
}
