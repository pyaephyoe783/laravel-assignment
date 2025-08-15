<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function showCountries(){
         $countries = [
        'Myanmar' => [
            'Yangon' => ['population' => 8000000, 'area' => 598],
            'Mandalay' => ['population' => 1200000, 'area' => 163],
        ],
        'Japan' => [
            'Tokyo' => ['population' => 14000000, 'area' => 2191],
            'Osaka' => ['population' => 2700000, 'area' => 225],
        ],
    ];

    return view('categories.index',['countries'=>$countries]);
}
}
