<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ServiceController extends Controller
{
public $products = [
    [
        "id" => 1,
        "name" => "Canna da Pesca Carbon X",
        "type" => "Canna",
        "price" => 79.90
    ],
    [
        "id" => 2,
        "name" => "Mulinello Shimano 2500",
        "type" => "Mulinello",
        "price" => 129.00
    ],
    [
        "id" => 3,
        "name" => "Esca Soft Minnow 10cm",
        "type" => "Esche",
        "price" => 5.50
    ],
    [
        "id" => 4,
        "name" => "Galleggiante Pro Float",
        "type" => "Accessori",
        "price" => 3.20
    ],
    [
        "id" => 5,
        "name" => "Kit Ami in Acciaio Inox",
        "type" => "Ami",
        "price" => 6.90
    ],
    [
        "id" => 6,
        "name" => "Filo Trecciato 150m",
        "type" => "Filo",
        "price" => 14.50
    ],
    [
        "id" => 7,
        "name" => "Borsa Porta Esche Waterproof",
        "type" => "Accessori",
        "price" => 24.90
    ],
];

    public function service(){
        return view('servizi.servizi', ['products'=> $this->products]);
    }

    public function detail($id){
        foreach ($this->products as $product) {
            if ($id == $product['id']) {
                return view('servizi.detail', ['product' => $product]);
            }
        }
    }

}
