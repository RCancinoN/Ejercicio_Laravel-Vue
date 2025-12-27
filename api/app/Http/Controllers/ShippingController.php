<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class ShippingController extends Controller
{
    public function index(){
        //Aca llamaria a la api de 3ros para el shipping, regresaré 200 fijos, solo para ejemplo me conecte a una api de pokemon
        $response = Http::get('https://pokeapi.co/api/v2/pokemon/pikachu');
        $miJson = $response->json();
        $pokenombre = $miJson['name'];
        $pokepeso = $miJson['weight'];
        $data = 200.00;
    return $data;
    }
}
