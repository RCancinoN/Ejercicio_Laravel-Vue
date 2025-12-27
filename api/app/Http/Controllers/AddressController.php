<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Address;
use App\Http\Resources\AddressResource;

class AddressController extends Controller
{
    public function show($client_id){
        $Addresses = Address::where('client_id',$client_id)->get();
        return AddressResource::collection($Addresses);
    }

    public function store(Request $request, $client_id)
    {
        $address = Address::create([
            'client_id' => $client_id,
            'line_1'    => $request->line_1,
            'line_2'    => $request->line_2,
            'city'      => $request->city,
            'state'     => $request->state,
            'zip'       => $request->zip,
        ]);

        return new AddressResource($address);
    }
}
