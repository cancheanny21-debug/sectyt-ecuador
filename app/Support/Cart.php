<?php

namespace App\Support;

use App\Models\Product;
use Illuminate\Support\Collection;

class Cart
{
    private const SESSION_KEY = 'cart';

    /**
     * @return array<int, int>
     */
    public function items(): array
    {
        return session(self::SESSION_KEY, []);
    }

    public function count(): int
    {
        return (int) array_sum($this->items());
    }

    public function add(int $productId, int $quantity): void
    {
        $items = $this->items();
        $items[$productId] = ($items[$productId] ?? 0) + $quantity;
        session([self::SESSION_KEY => $items]);
    }

    public function set(int $productId, int $quantity): void
    {
        $items = $this->items();

        if ($quantity < 1) {
            unset($items[$productId]);
        } else {
            $items[$productId] = $quantity;
        }

        session([self::SESSION_KEY => $items]);
    }

    public function remove(int $productId): void
    {
        $items = $this->items();
        unset($items[$productId]);
        session([self::SESSION_KEY => $items]);
    }

    public function clear(): void
    {
        session()->forget(self::SESSION_KEY);
    }

    /**
     * Cada línea toma el precio vigente en MySQL.
     *
     * @return Collection<int, array{product: Product, quantity: int, subtotal: float}>
     */
    public function lines(): Collection
    {
        $items = $this->items();

        if ($items === []) {
            return collect();
        }

        $products = Product::query()
            ->with('category')
            ->whereIn('id', array_keys($items))
            ->get()
            ->keyBy('id');

        return collect($items)
            ->map(function (int $quantity, int $productId) use ($products) {
                $product = $products->get($productId);

                if ($product === null) {
                    return null;
                }

                return [
                    'product' => $product,
                    'quantity' => $quantity,
                    'subtotal' => round((float) $product->price * $quantity, 2),
                ];
            })
            ->filter()
            ->values();
    }

    public function total(): float
    {
        return round((float) $this->lines()->sum('subtotal'), 2);
    }
}
