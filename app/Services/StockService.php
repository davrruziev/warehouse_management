<?php

namespace App\Services;

use App\Enums\StockMovementType;
use App\Models\Product;
use App\Models\StockMovement;
use InvalidArgumentException;
use Illuminate\Support\Facades\DB;

class StockService
{
    public function stockIn(
        Product $product,
        int $quantity,
        int $userId,
        ?string $description = null
    ): Product {
        if ($quantity <= 0) {
            throw new InvalidArgumentException(
                'Kirim miqdori 0 dan katta bo‘lishi kerak.'
            );
        }

        return DB::transaction(function () use (
            $product,
            $quantity,
            $userId,
            $description
        ) {
            $lockedProduct = Product::query()
                ->lockForUpdate()
                ->findOrFail($product->id);

            $quantityBefore = $lockedProduct->quantity;
            $quantityAfter = $quantityBefore + $quantity;

            $lockedProduct->update([
                'quantity' => $quantityAfter,
            ]);

            StockMovement::create([
                'product_id' => $lockedProduct->id,
                'user_id' => $userId,
                'type' => StockMovementType::IN,
                'quantity' => $quantity,
                'quantity_before' => $quantityBefore,
                'quantity_after' => $quantityAfter,
                'description' => $description,
            ]);

            return $lockedProduct->refresh();
        });
    }

    public function stockOut(
        Product $product,
        int $quantity,
        int $userId,
        ?string $description = null
    ): Product {
        if ($quantity <= 0) {
            throw new InvalidArgumentException(
                'Chiqim miqdori 0 dan katta bo‘lishi kerak.'
            );
        }

        return DB::transaction(function () use (
            $product,
            $quantity,
            $userId,
            $description
        ) {
            $lockedProduct = Product::query()
                ->lockForUpdate()
                ->findOrFail($product->id);

            $quantityBefore = $lockedProduct->quantity;

            if ($quantity > $quantityBefore) {
                throw new InvalidArgumentException(
                    "Omborda yetarli mahsulot yo‘q. Joriy qoldiq: {$quantityBefore}."
                );
            }

            $quantityAfter = $quantityBefore - $quantity;

            $lockedProduct->update([
                'quantity' => $quantityAfter,
            ]);

            StockMovement::create([
                'product_id' => $lockedProduct->id,
                'user_id' => $userId,
                'type' => StockMovementType::OUT,
                'quantity' => $quantity,
                'quantity_before' => $quantityBefore,
                'quantity_after' => $quantityAfter,
                'description' => $description,
            ]);

            return $lockedProduct->refresh();
        });
    }
}
