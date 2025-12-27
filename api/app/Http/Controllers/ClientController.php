<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Client;
use App\Http\Resources\ClientResource;

class ClientController extends Controller
{
    public function index(){
        $clients = Client::all();
        return ClientResource::collection($clients);
    }

    public function store(Request $request)
    {
        $client = Client::create($request->validate([
            'first_name'  => 'required|string',
            'last_name' => 'required|string'
        ]));

        return ClientResource::make($client);
    }
}
