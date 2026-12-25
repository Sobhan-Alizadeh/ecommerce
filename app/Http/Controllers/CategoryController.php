<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Category;

class CategoryController extends Controller
{
    public function index() {
        $categories = Category::all();
        return view('category.list', ['categories' => $categories]);
    }
    public function create() {
        return view('category.create');
    }
    public function insert(Request $request) {
        Category::create($request->all());
        return redirect('category/list');
    }
    public function edit(int $id) {
        $category = Category::find($id);
        return view('category.edit', ['category' => $category]);
    }
    public function update(Request $request) {
        $category = Category::find($request->id);
        $category->update($request->all());
        return redirect('category/list');
    }
    public function delete(int $id) {
        $category = Category::find($id);
        $category->delete($id);
        return redirect('category/list');
    }
    public function search(Request $request) {
        $categories = Category::where('name', 'like', "%{$request->search}%")->get();
        return view('category.list', ["categories" => $categories]);
    }
}