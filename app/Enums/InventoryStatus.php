<?php

namespace App\Enums;

enum InventoryStatus: string
{
    case DRAFT = 'draft';
    case COMPLETED = 'completed';
    case CANCELLED = 'cancelled';

    public function label(): string
    {
        return match ($this) {
            self::DRAFT => 'Jarayonda',
            self::COMPLETED => 'Yakunlangan',
            self::CANCELLED => 'Bekor qilingan',
        };
    }

    public function badgeClass(): string
    {
        return match ($this) {
            self::DRAFT => 'bg-yellow-100 text-yellow-700',
            self::COMPLETED => 'bg-green-100 text-green-700',
            self::CANCELLED => 'bg-red-100 text-red-700',
        };
    }
}
