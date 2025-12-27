<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Client;
use App\Models\Address;
use App\Models\Order_Product;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Order extends Model
{
    protected $fillable = ['products_subtotal', 'tax_total', 'shipping', 'total', 'client_id', 'address_id',];

    public function clients(): BelongsTo
    {

        return $this->belongsTo(Client::class);

    }

    public function addresses(): BelongsTo
    {

        return $this->belongsTo(Address::class);

    }

    public function products(): BelongsToMany
    {
        return $this->belongsToMany(Product::class, 'order_products')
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
