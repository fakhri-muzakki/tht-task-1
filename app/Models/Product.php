<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Override;

class Product extends Model
{
    use HasUuids, SoftDeletes, HasFactory;

    protected $fillable = ["name", "price", "inventory"];

    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    #[Override]
    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
        ];
    }
}
