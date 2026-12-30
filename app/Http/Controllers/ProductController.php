<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Category;

class ProductController extends Controller
{
    public function show(int $id)
    {
        return view('product.single', ['product-id' => $id]);
    }

    public function index()
    {
        $products = Product::all();
        foreach($products as $product) {
            $product -> image_gallery = json_decode($product->image_gallery);
        }
        $categories = Category::all();
        return view('product.list', ['products' => $products], ['categories' => $categories]);
    }

    public function create()
    {
        $categories = Category::all();
        return view('product.create', ['categories' => $categories]);
    }

    public function insert(Request $request)
    {
        $data = $request->all();
        $data['isActive'] = $request->has('isActive');
        if ($data['discount']) {
            $data['final_price'] = $data['price'] - ($data['price'] * floatval($data['discount'] / 100));
        } else {
            $data['final_price'] = $data['price'];
        }
        if (isset($data['main_image'])) {
            $originalMainImageFileName = $data['main_image']->getClientOriginalName();
            $mainImageFileName = time() . $originalMainImageFileName;
            $mainImagePath = $request->file('main_image')->storeAs(
                'images/product',
                $mainImageFileName,
                'public'
            );
            $data['main_image'] = $mainImagePath;
        }
        if ($request->file('image_gallery')) {
            $imageGalleryPath = [];
            foreach ($request->file('image_gallery') as $image) {
                $imageGalleryPath[] = $image->store('images/product', 'public');
            }
            $data['image_gallery'] = json_encode($imageGalleryPath);
        }
        Product::create($data);
        return redirect('product/list');
    }

    public function edit(int $id)
    {
        $product = Product::find($id);
        $categories = Category::all();
        return view('product.edit', ['product' => $product], ['categories' => $categories]);
    }

    public function update(Request $request)
    {
        $data = $request->all();
        $data['isActive'] = $request->has('isActive');
        if ($data['discount']) {
            $data['final_price'] = $data['price'] - ($data['price'] * floatval($data['discount'] / 100));
        } else {
            $data['final_price'] = $data['price'];
        }
        if (isset($data['main_image'])) {
            $originalMainImageFileName = $data['main_image']->getClientOriginalName();
            $mainImageFileName = time() . $originalMainImageFileName;
            $mainImagePath = $request->file('main_image')->storeAs(
                'images/product',
                $mainImageFileName,
                'public'
            );
            $data['main_image'] = $mainImagePath;
        }
        if ($request->file('image_gallery')) {
            $imageGalleryPath = [];
            foreach ($request->file('image_gallery') as $image) {
                $imageGalleryPath[] = $image->store('images/product', 'public');
            }
            $data['image_gallery'] = json_encode($imageGalleryPath);
        }
        $product = Product::find($request->id);
        $product->update($data);
        return redirect('product/list');
    }

    public function delete(int $id)
    {
        $product = Product::find($id);
        $product->delete();
        return redirect('product/list');
    }

    public function search(Request $request)
    {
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
