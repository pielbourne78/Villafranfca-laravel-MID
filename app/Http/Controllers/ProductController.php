<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    protected function readAll()
    {
        if (!Storage::exists('products.json')) {
            Storage::put('products.json', json_encode([]));
        }
        $json = Storage::get('products.json');
        return json_decode($json, true) ?? [];
    }

    protected function saveAll($products)
    {
        Storage::put('products.json', json_encode($products, JSON_PRETTY_PRINT));
    }

    public function home()
    {
        $products = $this->readAll();
        $featured = array_slice($products, 0, 3); // only first 3 products
        return view('home', compact('featured'));
    }

    public function index()
    {
        $products = $this->readAll();
        return view('products.index', compact('products'));
    }

    public function create()
    {
        return view('products.create');
    }

    public function store(Request $request)
    {
        $products = $this->readAll();

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('products', 'public');
        }

        $products[] = [
            'id' => uniqid(),
            'name' => $request->name,
            'price' => $request->price,
            'image' => $imagePath
        ];

        $this->saveAll($products);
        return redirect()->route('products.index');
    }

    public function edit($id)
    {
        $products = $this->readAll();
        $product = collect($products)->firstWhere('id', $id);
        return view('products.edit', compact('product'));
    }

    public function update(Request $request, $id)
    {
        $products = $this->readAll();

        foreach ($products as &$product) {
            if ($product['id'] === $id) {
                $product['name'] = $request->name;
                $product['price'] = $request->price;

                if ($request->hasFile('image')) {
                    $product['image'] = $request->file('image')->store('products', 'public');
                }
                break;
            }
        }

        $this->saveAll($products);
        return redirect()->route('products.index');
    }

    public function destroy($id)
    {
        $products = $this->readAll();
        $products = array_filter($products, fn($p) => $p['id'] !== $id);
        $this->saveAll(array_values($products));
        return redirect()->route('products.index');
    }
}