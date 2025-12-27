<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Product;
use App\Models\Order_Product;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Tax extends Model
{
    protected $table = "taxes";
    public function products(): HasMany

    {

        return $this->hasMany(Product::class);

    }
    public function order_products(): HasMany

    {

        return $this->hasMany(Order_Product::class);

    }
}
