<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Address;
use App\Models\Order;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Client extends Model
{
    protected $fillable = ['first_name', 'last_name'];

    public function addresses(): HasMany

    {

        return $this->hasMany(Address::class);

    }

    public function orders(): HasMany

    {

        return $this->hasMany(Order::class);

    }
}
