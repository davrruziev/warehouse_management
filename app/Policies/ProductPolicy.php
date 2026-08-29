<?php

namespace App\Policies;

use App\Models\Product;
use App\Models\User;

class ProductPolicy
{
    /**
     * Admin barcha amallarni bajarishi mumkin.
     */
    public function before(User $user): ?bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        return null;
    }

    /**
     * Mahsulotlar ro‘yxatini ko‘rish.
     */
    public function viewAny(User $user): bool
    {
        return true;
    }

    /**
     * Bitta mahsulotni ko‘rish.
     */
    public function view(User $user, Product $product): bool
    {
        return $user->products()
            ->whereKey($product->id)
            ->exists();
    }

    /**
     * Mahsulot yaratish.
     */
    public function create(User $user): bool
    {
        return false;
    }

    /**
     * Mahsulotni tahrirlash.
     */
    public function update(
        User $user,
        Product $product
    ): bool {
        return false;
    }

    /**
     * Mahsulotni o‘chirish.
     */
    public function delete(
        User $user,
        Product $product
    ): bool {
        return false;
    }

    /**
     * O‘chirilgan mahsulotni tiklash.
     */
    public function restore(
        User $user,
        Product $product
    ): bool {
        return false;
    }

    /**
     * Mahsulotni butunlay o‘chirish.
     */
    public function forceDelete(
        User $user,
        Product $product
    ): bool {
        return false;
    }
}
