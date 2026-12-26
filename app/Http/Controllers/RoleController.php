<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;


use App\Models\Role;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class RoleController extends Controller
{
    public function index() {
        $roles = Role::all();
        return view('role.list', ['roles' => $roles]);
    }
    public function create() {
        return view('role.create');
    }
    public function insert(Request $request) {
        Role::create($request->all());
        return redirect('role/list');
    }
    public function edit(int $id) {
        $role = Role::find($id);
        return view('role.edit', ['role' => $role]);
    }
    public function update(Request $request) {
        $role = Role::find($request->id);
        $role->update($request->all());
        return redirect('role/list');
    }
    public function delete(int $id) {
        $role = Role::find($id);
        $role->delete($id);
        return redirect('role/list');
    }
    public function search(Request $request) {
        $roles = Role::where('name', 'like', "%{$request->search}%")->get();
        return view('role.list', ["roles" => $roles]);
    }
}