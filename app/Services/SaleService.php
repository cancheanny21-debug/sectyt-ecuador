<?php

namespace App\Services;

use App\Exceptions\InsufficientStockException;
use App\Exceptions\SaleStateException;
use App\Models\Customer;
use App\Models\Product;
use App\Models\Sale;
use Illuminate\Support\Facades\DB;

class SaleService
{
    /**
     * Crea un pedido pendiente. El precio sale de MySQL y el stock todavía no se descuenta.
     *
     * @param  array<int, array{product_id: int, quantity: int}>  $lines
     */
    public function register(Customer $customer, array $lines, string $paymentMethod, ?int $userId): Sale
    {
        $quantities = [];

        foreach ($lines as $line) {
            $productId = (int) $line['product_id'];
            $quantity = (int) $line['quantity'];
            $quantities[$productId] = ($quantities[$productId] ?? 0) + $quantity;
        }

        if ($quantities === []) {
            throw new SaleStateException('El pedido no tiene productos.');
        }

        return DB::transaction(function () use ($customer, $quantities, $paymentMethod, $userId) {
            $rows = [];
            $total = 0.0;

            foreach ($quantities as $productId => $quantity) {
                $product = Product::query()->whereKey($productId)->lockForUpdate()->first();

                if ($product === null || ! $product->is_active) {
                    throw new SaleStateException('Uno de los productos ya no está disponible.');
                }

                if ($quantity < 1 || $quantity > $product->stock) {
                    throw new InsufficientStockException(
                        $product->name.' '.$product->model.' solo tiene '.$product->stock.' unidades disponibles.'
                    );
                }

                $subtotal = round((float) $product->price * $quantity, 2);
                $total += $subtotal;
                $rows[] = [
                    'product_id' => $product->id,
                    'quantity' => $quantity,
                    'unit_price' => $product->price,
                    'subtotal' => $subtotal,
                ];
            }

            $sale = Sale::query()->create([
                'customer_id' => $customer->id,
                'user_id' => $userId,
                'sale_date' => now()->toDateString(),
                'total' => round($total, 2),
                'payment_method' => $paymentMethod,
                'status' => Sale::STATUS_PENDING,
            ]);

            $sale->details()->createMany($rows);

            return $sale->load('details');
        });
    }

    /**
     * Confirma el pedido y descuenta el stock una sola vez.
     */
    public function confirm(Sale $sale): void
    {
        DB::transaction(function () use ($sale) {
            $locked = Sale::query()->whereKey($sale->id)->lockForUpdate()->firstOrFail();

            if ($locked->status !== Sale::STATUS_PENDING) {
                throw new SaleStateException('Solo se puede confirmar un pedido pendiente.');
            }

            $locked->load('details');

            foreach ($locked->details as $detail) {
                $product = Product::query()->whereKey($detail->product_id)->lockForUpdate()->firstOrFail();

                if ($product->stock < $detail->quantity) {
                    throw new InsufficientStockException(
                        $product->name.' '.$product->model.' solo tiene '.$product->stock.' unidades disponibles.'
                    );
                }

                $product->decrement('stock', $detail->quantity);
            }

            $locked->update(['status' => Sale::STATUS_CONFIRMED]);
        });
    }

    /**
     * Marca la entrega. El stock ya se descontó al confirmar.
     */
    public function deliver(Sale $sale): void
    {
        DB::transaction(function () use ($sale) {
            $locked = Sale::query()->whereKey($sale->id)->lockForUpdate()->firstOrFail();

            if ($locked->status !== Sale::STATUS_CONFIRMED) {
                throw new SaleStateException('Solo se puede entregar un pedido confirmado.');
            }

            $locked->update(['status' => Sale::STATUS_DELIVERED]);
        });
    }

    /**
     * Cancela el pedido. Devuelve el stock solo si ya se había confirmado o entregado.
     */
    public function cancel(Sale $sale): void
    {
        DB::transaction(function () use ($sale) {
            $locked = Sale::query()->whereKey($sale->id)->lockForUpdate()->firstOrFail();

            if ($locked->status === Sale::STATUS_CANCELLED) {
                throw new SaleStateException('Este pedido ya está cancelado.');
            }

            if (! in_array($locked->status, [Sale::STATUS_PENDING, Sale::STATUS_CONFIRMED, Sale::STATUS_DELIVERED], true)) {
                throw new SaleStateException('Este pedido no se puede cancelar.');
            }

            if (in_array($locked->status, [Sale::STATUS_CONFIRMED, Sale::STATUS_DELIVERED], true)) {
                $locked->load('details');

                foreach ($locked->details as $detail) {
                    $product = Product::query()->whereKey($detail->product_id)->lockForUpdate()->firstOrFail();
                    $product->increment('stock', $detail->quantity);
                }
            }

            $locked->update(['status' => Sale::STATUS_CANCELLED]);
        });
    }
}
