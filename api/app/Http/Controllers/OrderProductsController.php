<?php

namespace App\Http\Controllers;

use App\Models\Order_Product;
use App\Http\Resources\OrderProductsResource;

use Illuminate\Http\Request;

class OrderProductsController extends Controller
{
    public function show($order_id){
        $Addresses = Order_Product::where('order_id',$order_id)->get();
        return OrderProductsResource::collection($Addresses);
    }
}
