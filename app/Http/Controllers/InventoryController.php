<?php

namespace App\Http\Controllers;

use App\Enums\InventoryStatus;
use App\Http\Requests\StoreInventoryRequest;
use App\Http\Requests\UpdateInventoryItemRequest;
use App\Models\Inventory;
use App\Models\InventoryItem;
use App\Models\Product;
use App\Services\InventoryService;
use DomainException;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use Throwable;

class   InventoryController extends Controller
{

    public function __construct(
        private readonly InventoryService $inventoryService
    ) {
    }

    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search'));
        $status = $request->query('status');

        $inventories = Inventory::query()
            ->with('user:id,name')
            ->withCount([
                'items',
                'items as counted_items_count' => function (Builder $query): void {
                    $query->whereNotNull('actual_quantity');
                },
                'items as difference_items_count' => function (Builder $query): void {
                    $query->where('difference', '!=', 0);
                },
            ])
            ->search($search)
            ->when(
                InventoryStatus::tryFrom((string) $status),
                fn (
                    Builder $query,
                    InventoryStatus $inventoryStatus
                ): Builder => $query->where(
                    'status',
                    $inventoryStatus->value
                )
            )
            ->latest()
            ->paginate(15)
            ->withQueryString();

        $statuses = InventoryStatus::cases();

        return view('inventories.index', compact(
            'inventories',
            'statuses',
            'search',
            'status'
        ));
    }

    public function create(): View
    {
        $activeProductsCount = Product::query()
            ->active()
            ->count();

        return view(
            'inventories.create',
            compact('activeProductsCount')
        );
    }

    public function store(
        StoreInventoryRequest $request
    ): RedirectResponse {
        $inventory = $this->inventoryService->create(
            data: $request->validated(),
            userId: auth()->id()
        );

        return redirect()
            ->route('inventories.show', $inventory)
            ->with(
                'success',
                "Inventarizatsiya yaratildi. {$inventory->items_count} ta mahsulot ro‘yxatga olindi."
            );
    }

    public function show(Inventory $inventory): View
    {
        $inventory->load([
            'user:id,name',
            'items' => function ($query): void {
                $query
                    ->with([
                        'product:id,category_id,unit_id,name,code',
                        'product.category:id,name',
                        'product.unit:id,name,symbol',
                    ])
                    ->orderBy('id');
            },
        ]);

        $totalItems = $inventory->items->count();

        $countedItems = $inventory->items
            ->whereNotNull('actual_quantity')
            ->count();

        $differenceItems = $inventory->items
            ->whereNotNull('difference')
            ->where('difference', '!=', 0)
            ->count();

        $progress = $totalItems > 0
            ? (int) round(($countedItems / $totalItems) * 100)
            : 0;

        return view('inventories.show', compact(
            'inventory',
            'totalItems',
            'countedItems',
            'differenceItems',
            'progress'
        ));
    }

    public function updateItem(
        UpdateInventoryItemRequest $request,
        Inventory $inventory,
        InventoryItem $item
    ): RedirectResponse {
        try {
            $this->inventoryService->updateItem(
                inventory: $inventory,
                item: $item,
                actualQuantity: $request->integer('actual_quantity'),
                description: $request->input('description')
            );
        } catch (DomainException $exception) {
            return back()
                ->withInput()
                ->with('error', $exception->getMessage());
        }

        return back()->with(
            'success',
            'Mahsulotning haqiqiy miqdori saqlandi.'
        );
    }

    public function complete(
        Inventory $inventory
    ): RedirectResponse {
        try {
            $this->inventoryService->complete(
                inventory: $inventory,
                userId: auth()->id()
            );
        } catch (DomainException $exception) {
            return back()->with(
                'error',
                $exception->getMessage()
            );
        } catch (Throwable $exception) {
            report($exception);

            return back()->with(
                'error',
                'Inventarizatsiyani yakunlashda xatolik yuz berdi.'
            );
        }

        return redirect()
            ->route('inventories.show', $inventory)
            ->with(
                'success',
                'Inventarizatsiya muvaffaqiyatli yakunlandi va mahsulot qoldiqlari yangilandi.'
            );
    }
}
