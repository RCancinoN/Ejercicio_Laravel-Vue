<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Tax;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Product extends Model
{
    protected $fillable=['name','price','image'];

    public function tax(): BelongsTo
    {

        return $this->belongsTo(Tax::class);

    }

    public function orders(): BelongsToMany
    {
        return $this->belongsToMany(Order::class, 'order_products')
            ->using(Order_Product::class)
            ->withPivot([
                'id',
                'quantity',
                'price',
                'subtotal',
                'tax_total',
                'total',
                'tax_id'
            ])
            ->withTimestamps();
    }
}
