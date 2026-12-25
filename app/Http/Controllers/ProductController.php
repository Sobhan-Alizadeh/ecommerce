<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function show(int $id) {
         return view('product.single', ['product-id' => $id]);
    }
}
