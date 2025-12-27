<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Http\Resources\OrderResource;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{

    public function index(){
        $orders = Order::all();
        return OrderResource::collection($orders);
    }

    public function store(Request $request)
    {
        return DB::transaction(function () use ($request) {

            $order = Order::create([
                'client_id' => $request->client_id,
                'address_id' => $request->address_id,
                'products_subtotal' => $request->products_subtotal,
                'tax_total' => $request->tax_total,
                'shipping' => $request->shipping,
                'total' => $request->total,
            ]);

            $products = [];

            foreach ($request->products as $product) {
                $products[$product['id']] = [
                    'quantity'   => $product['quantity'],
                    'price'      => $product['price'],
                    'subtotal'   => $product['subtotal'],
                    'tax_total'  => $product['tax_total'],
                    'total'      => $product['total'],
                    'tax_id'     => $product['tax_id'],
                ];
            }

            $order->products()->attach($products);

            return new OrderResource($order->load('products'));
        });
    }
}
