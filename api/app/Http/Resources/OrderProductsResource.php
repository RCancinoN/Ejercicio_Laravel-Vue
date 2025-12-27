<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class OrderProductsResource extends JsonResource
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
            'quantity'=> $this->quantity,
            'price'=> $this->price,
            'subtotal'=> $this->subtotal,
            'tax_total'=> $this->tax_total,
            'total'=> $this->total,
            'product'=> $this->product->name,
            'order_id'=> $this->order_id,
            'tax' =>$this->tax->tax
        ];
    }
}
