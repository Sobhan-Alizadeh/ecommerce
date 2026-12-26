<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Category;

class ProductController extends Controller
{
    public function show(int $id) {
         return view('product.single', ['product-id' => $id]);
    }

    public function index() {
        $products = Product::all();
        $categories = Category::all();
        return view('product.list', ['products' => $products], ['categories' => $categories]);
    }
    public function create() {
        $categories = Category::all();
        return view('product.create', ['categories' => $categories]);
    }
    public function insert(Request $request) {
        Product::create($request->all());
        return redirect('product/list');
    }
    public function edit(int $id) {
        $product = Product::find($id);
        $categories = Category::all();
        return view('product.edit', ['product' => $product], ['categories' => $categories]);
    }
    public function update(Request $request) {
        $product = Product::find($request->id);
        $product->update($request->all());
        return redirect('product/list');
    }
    public function delete(int $id) {
        $product = Product::find($id);
        $product->delete($id);
        return redirect('product/list');
    }
    public function search(Request $request) {
        $products = Product::where('name', 'like', "%{$request->search}%")
        ->orWhere('description', 'like', "%{$request->search}%")
        ->orWhere('price', 'like', "%{$request->search}%")
        ->orWhere('discount', 'like', "%{$request->search}%")
        ->orWhere('stock', 'like', "%{$request->search}%")
        ->orWhere('category_id', 'like', "%{$request->search}%")->get();

        $categories = Category::all();
        return view('product.list', ["products" => $products], ['categories' => $categories]);
    }
}
