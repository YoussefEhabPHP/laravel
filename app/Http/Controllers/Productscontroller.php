<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class Productscontroller extends Controller
{
    public function page(Request $request)
{
    $products = $request->session()->get('products', [
        ['id' => 1, 'name' => 'Laptop', 'price' => 25000],
        ['id' => 2, 'name' => 'Phone', 'price' => 15000],
    ]);

    return view('products.index', compact('products'));
}

public function create()
{
    return view('products.create');
}

public function save(Request $request)
{
    $validated = $request->validate([
        'name' => 'required|string|max:255',
        'price' => 'required|numeric|min:0',
    ]);

    $products = $request->session()->get('products', [
        ['id' => 1, 'name' => 'Laptop', 'price' => 25000],
        ['id' => 2, 'name' => 'Phone', 'price' => 15000],
    ]);

    $nextId = count($products) > 0
        ? max(array_column($products, 'id')) + 1
        : 1;

    $products[] = [
        'id' => $nextId,
        'name' => $validated['name'],
        'price' => $validated['price'],
    ];

    $request->session()->put('products', $products);

    return redirect()->route('products.page');
}

public function details(Request $request, string $id)
{
    $products = $request->session()->get('products', [
        ['id' => 1, 'name' => 'Laptop', 'price' => 25000],
        ['id' => 2, 'name' => 'Phone', 'price' => 15000],
    ]);

    $product = collect($products)->firstWhere('id', (int) $id);

    abort_if(!$product, 404);

    return view('products.show', compact('product'));
}

public function remove(Request $request, string $id)
{
    $products = $request->session()->get('products', [
        ['id' => 1, 'name' => 'Laptop', 'price' => 25000],
        ['id' => 2, 'name' => 'Phone', 'price' => 15000],
    ]);

    $products = array_values(array_filter(
        $products,
        fn ($product) => $product['id'] !== (int) $id
    ));

    $request->session()->put('products', $products);

    return redirect()->route('products.page');
}
};