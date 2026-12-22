<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class Productscontroller extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
         $products = [
            [
                'id' => 1,
                'name' => 'Laptop',
                'price' => 25000
            ],
            [
                'id' => 2,
                'name' => 'Phone',
                'price' => 15000
            ]
        ];

        return response()->json($products); // i typed this code to return all products in json format when you send get method to this index method in postman
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)//in postman post method send data to this store method ,create new product and return response
    {
        return response()->json(['message' => ' created Hello from productscontroller store method!']);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id) // 127.0.0.1/api/products/1
    {
        $product = [
            'id' => $id,
            'name' => 'Laptop',
            'price' => 25000
        ];

        return response()->json($product); // in postman get method send data to this show method and return response
    }
    
    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)//127.0.0.1/api/products/1 with put and patch method in postman send data to this update method and return response
    {
        return response()->json(['message' => "Hello from productscontroller update method! ID: $id"]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)//127.0.0.1/api/products/1 with delete method in postman send data to this destroy method and return response
    {
        return response()->json(['message' => "Hello from productscontroller destroy method! ID: $id"]);
    }
}
