<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Client;
use App\Models\Order;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Address extends Model
{
    protected $table = "addresses";
    
    protected $fillable = [
        'client_id',
        'line_1',
        'line_2',
        'city',
        'state',
        'zip'
    ];

    public function clients(): BelongsTo
    {

        return $this->belongsTo(Client::class);

    }

    public function orders(): HasMany

    {

        return $this->hasMany(Order::class);

    }

}
