<?php

namespace App\Models;

use App\Enums\InventoryStatus;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Inventory extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'name',
        'status',
        'description',
        'completed_at',
    ];

    protected function casts(): array
    {
        return [
            'status' => InventoryStatus::class,
            'completed_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(InventoryItem::class);
    }

    public function scopeDraft(Builder $query): Builder
    {
        return $query->where(
            'status',
            InventoryStatus::DRAFT->value
        );
    }

    public function scopeCompleted(Builder $query): Builder
    {
        return $query->where(
            'status',
            InventoryStatus::COMPLETED->value
        );
    }

    public function scopeCancelled(Builder $query): Builder
    {
        return $query->where(
            'status',
            InventoryStatus::CANCELLED->value
        );
    }

    public function isDraft(): bool
    {
        return $this->status === InventoryStatus::DRAFT;
    }

    public function isCompleted(): bool
    {
        return $this->status === InventoryStatus::COMPLETED;
    }

    public function isCancelled(): bool
    {
        return $this->status === InventoryStatus::CANCELLED;
    }

    public function scopeSearch(
        Builder $query,
        ?string $search
    ): Builder {
        return $query->when(
            filled($search),
            function (Builder $query) use ($search): Builder {
                return $query->where(function (Builder $query) use ($search): void {
                    $query
                        ->where('name', 'ilike', "%{$search}%")
                        ->orWhere('description', 'ilike', "%{$search}%");
                });
            }
        );
    }
}
