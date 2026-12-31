<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\User;
use App\Models\Role;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function index()
    {
        $users = User::all();
        $roles = Role::all();
        return view('user.list', ['users' => $users], ['roles' => $roles]);
    }

    public function create()
    {
        $roles = Role::all();
        return view('user.create', ['roles' => $roles]);
    }

    public function insert(Request $request)
    {
        $data = $request->all();
        if (isset($data['profile_image'])) {
            $originalProfileImageFileName = $data['profile_image']->getClientOriginalName();
            $ProfileImageFileName = time() . $originalProfileImageFileName;
            $ProfileImagePath = $request->file('profile_image')->storeAs(
                'images/user',
                $ProfileImageFileName,
                'public'
            );
            $data['profile_image'] = $ProfileImagePath;
        }
        User::create($data);
        return redirect('user/list');
    }

    public function edit(int $id)
    {
        $user = User::find($id);
        $roles = Role::all();
        return view('user.edit', ['user' => $user], ['roles' => $roles]);
    }

    public function update(Request $request)
    {
        $data = $request->all();
        if (isset($data['profile_image'])) {
            $originalProfileImageFileName = $data['profile_image']->getClientOriginalName();
            $ProfileImageFileName = time() . $originalProfileImageFileName;
            $ProfileImagePath = $request->file('profile_image')->storeAs(
                'images/user',
                $ProfileImageFileName,
                'public'
            );
            $data['profile_image'] = $ProfileImagePath;
        }
        $user = User::find($request->id);
        if (!($request->password)) {
            $user->update([
                $user->name = $data['name'],
                $user->email = $data['email'],
                $user->role = $data['role'],
                $user->profile_image = $data['profile_image'],
            ]);
        } else {
            $user->update($data);
        }
        return redirect('user/list');
    }

    public function delete(int $id)
    {
        $user = User::find($id);
        $user->delete();
        return redirect('user/list');
    }

    public function search(Request $request)
    {
        $users = User::where('name', 'like', "%{$request->search}%")->orWhere('email', 'like', "%{$request->search}%")->get();
        return view('user.list', ["users" => $users]);
    }

    //--------sign-up/login functions--------
    public function signIn()
    {
        return view('login');
    }

    public function signUp()
    {
        return view('signUp');
    }

    public function store(Request $request)
    {
        $user = User::where('email', $request->email)->first();
        if (!$user) {
            $user = User::create($request->all());
            Auth::login($user);
            return redirect()->intended('/');
        } else {
            return redirect()->back()->with('signUp-failed', "این کاربر قبلا ثبت‌نام شده است!");
        }
    }

    public function login(Request $request)
    {
        $user = User::where('email', $request->email)->first();
        if ($user && Hash::check($request->password, $user->password)) {
            Auth::login($user);
            return redirect()->intended('/');
        } elseif ($user && !(Hash::check($request->password, $user->password))) {
            return redirect()->back()->with('password-failed', "رمز عبور وارد شده صحیح نمی‌باشد");
        } else {
            return redirect("user/sign-up")->with('login-failed', "کاربری یافت نشد لطفا ابتدا ثبت‌نام کنید");
        }
    }

    public function logout()
    {
        Auth::logout();
        return redirect()->back();
    }

    //--------profile--------
    public function showProfile()
    {
        if (Auth::check()) {
            $user = Auth::user();
            $roles = Role::all();
            return view('user.profile', ["user" => $user], ["roles" => $roles]);
        } else {
            return redirect()->intended('/');
        }
    }
}
