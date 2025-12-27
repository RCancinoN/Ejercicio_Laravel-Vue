<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class OrderResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id'=> $this->id,
            'products_subtotal'=> $this->products_subtotal,
            'tax_total'=> $this->tax_total,
            'shipping'=> $this->shipping,
            'total'=> $this->total,
            'client_id' => $this->client_id,
            'address_id' => $this->address_id,
        ];
    }
}
