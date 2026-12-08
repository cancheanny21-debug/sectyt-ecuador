<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'customer_id',
    'user_id',
    'sale_date',
    'total',
    'payment_method',
    'status',
])]
class Sale extends Model
{
    public const STATUS_PENDING = 'pendiente';

    public const STATUS_CONFIRMED = 'confirmado';

    public const STATUS_DELIVERED = 'entregado';

    public const STATUS_CANCELLED = 'cancelado';

    public const PAYMENT_METHODS = ['Efectivo', 'Transferencia', 'Tarjeta'];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'sale_date' => 'date',
            'total' => 'decimal:2',
        ];
    }

    /**
     * El pedido pertenece a un cliente.
     */
    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    /**
     * El administrador que registró la venta. Es nulo si el pedido nació en la tienda pública.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Un pedido tiene varias líneas de detalle.
     */
    public function details(): HasMany
    {
        return $this->hasMany(SaleDetail::class);
    }

    public function scopePending(Builder $query): Builder
    {
        return $query->where('status', self::STATUS_PENDING);
    }

    public function scopeConfirmed(Builder $query): Builder
    {
        return $query->where('status', self::STATUS_CONFIRMED);
    }

    /**
     * Ingresos ya concretados: el pedido se confirmó o ya se entregó.
     * Pendientes y cancelados no suman.
     */
    public function scopeEarned(Builder $query): Builder
    {
        return $query->whereIn('status', [
            self::STATUS_CONFIRMED,
            self::STATUS_DELIVERED,
        ]);
    }

    public function canConfirm(): bool
    {
        return $this->status === self::STATUS_PENDING;
    }

    public function canDeliver(): bool
    {
        return $this->status === self::STATUS_CONFIRMED;
    }

    public function canCancel(): bool
    {
        return in_array($this->status, [
            self::STATUS_PENDING,
            self::STATUS_CONFIRMED,
            self::STATUS_DELIVERED,
        ], true);
    }
}
