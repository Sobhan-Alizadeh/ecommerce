<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\UserController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CategoryController;
use App\Http\Middleware\StoreIntendedUrl;

Route::get('/', function () {
    return view('home');
});

Route::get('/user/list', [UserController::class, 'index']);
Route::post('/user/store', [UserController::class, 'store'])->withoutMiddleware([StoreIntendedUrl::class]);
Route::get('/user/login', [UserController::class, 'signIn'])->withoutMiddleware([StoreIntendedUrl::class]);
Route::get('/user/sign-up', [UserController::class, 'signUp'])->withoutMiddleware([StoreIntendedUrl::class]);
Route::post('/user/login-check', [UserController::class, 'login'])->withoutMiddleware([StoreIntendedUrl::class]);
Route::post('/user/logout', [UserController::class, 'logout'])->withoutMiddleware([StoreIntendedUrl::class]);
Route::get('/user/create', [UserController::class, 'create']);
Route::post('/user/insert', [UserController::class, 'insert']);
Route::get('/user/edit/{id}', [UserController::class, 'edit']);
Route::post('/user/update', [UserController::class, 'update']);
Route::get('/user/delete/{id}', [UserController::class, 'delete']);

Route::get('/product', [ProductController::class, 'index']);
Route::get('/product/single', function () {
    return view('product.single');
});

Route::get('/category', [CategoryController::class, 'index']);