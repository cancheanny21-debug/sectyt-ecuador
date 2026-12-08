<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'first_name',
    'last_name',
    'identification',
    'email',
    'phone',
    'address',
])]
class Customer extends Model
{
    /**
     * Un cliente puede registrar varios pedidos.
     */
    public function sales(): HasMany
    {
        return $this->hasMany(Sale::class);
    }

    public function fullName(): string
    {
        return trim($this->first_name.' '.$this->last_name);
    }
}
