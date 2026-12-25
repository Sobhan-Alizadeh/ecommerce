<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function index() {
        $users = User::all();
        return view('admin.listUser', ['users' => $users]);
    }
    public function create() {
        return view('admin.createUser');
    }
    public function insert(Request $request) {
        User::create($request->all());
        return redirect('user/list');
    }
    public function edit(int $id) {
        $user = User::find($id);
        return view('admin.editUser', ['user' => $user]);
    }
    public function update(Request $request) {
        $user = User::find($request->id);
        $user->update($request->all());
        return redirect('user/list');
    }
    public function delete(int $id) {
        $user = User::find($id);
        $user->delete($id);
        return redirect('user/list');
    }
    public function search(Request $request) {
        $users = User::where('name', 'like', "%{$request->search}%")->orWhere('email', 'like', "%{$request->search}%")->get();
        return view('admin.listUser', ["users" => $users]);
    }

    public function signIn(){
        return view('login');
    }
    public function signUp(){
        return view('signUp');
    }
    public function store(Request $request) {
        $user = User::where('email', $request->email)->first();
        if(!$user) {
            $user = User::create($request->all());
            Auth::login($user);
            return redirect()->intended('/');
        } else {
            return redirect()->back()->with('signUp-failed', "این کاربر قبلا ثبت‌نام شده است!");
        }
    }
    public function login(Request $request) {
        $user = User::where('email', $request->email)->first();
        if($user && Hash::check($request->password, $user->password)) {
            Auth::login($user);
            // dd(session()->get('url.intended'));
            return redirect()->intended('/');
        } elseif($user && !(Hash::check($request->password, $user->password))) {
            return redirect()->back()->with('password-failed', "رمز عبور وارد شده صحیح نمی‌باشد");
        } else {
            return redirect("user/sign-up")->with('login-failed', "کاربری یافت نشد لطفا ابتدا ثبت‌نام کنید");
        }
    }
    public function logout() {
        Auth::logout();
        return redirect()->back();
    }
}
