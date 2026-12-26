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
        $categories = Category::all();
        return view('category.create', ['categories' => $categories]);
    }
    public function insert(Request $request) {
        $categories = Category::all();
        foreach ($categories as $category) {
            if($request->name == $category->name) {
                return redirect()->back()->with('message_exist_category', "دسته‌بندی وارد شده تکراری است");
            }
        }
        Category::create($request->all());
        return redirect('category/list');
    }
    public function edit(int $id) {
        $category = Category::find($id);
        $categories = Category::all();
        return view('category.edit', ['category' => $category], ['categories' => $categories]);
    }
    public function update(Request $request) {
        $category = Category::find($request->id);
        $category->update($request->all());
        return redirect('category/list');
    }
    public function delete(int $id) {
        $category = Category::find($id);
        $category->delete();
        return redirect('category/list');
    }
    public function search(Request $request) {
        $categories = Category::where('name', 'like', "%{$request->search}%")->get();
        return view('category.list', ["categories" => $categories]);
    }
}