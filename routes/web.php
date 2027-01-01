<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\UserController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\RoleController;
use App\Http\Middleware\StoreIntendedUrl;

Route::get('/', function () {
    return view('home');
});


Route::get('/dashboard', function () {
    return view('admin.panel');
});


Route::group([
    'prefix' => 'user',
    'controller' => UserController::class,
    'as' => 'user.',
], function () {
    Route::get('/list', 'index');
    Route::post('/store', 'store')->withoutMiddleware([StoreIntendedUrl::class]);
    Route::get('/login', 'signIn')->withoutMiddleware([StoreIntendedUrl::class]);
    Route::get('/sign-up', 'signUp')->withoutMiddleware([StoreIntendedUrl::class]);
    Route::post('/login-check', 'login')->withoutMiddleware([StoreIntendedUrl::class]);
    Route::post('/logout', 'logout')->withoutMiddleware([StoreIntendedUrl::class]);

    Route::get('/create', 'create');
    Route::post('/insert', 'insert');
    Route::get('/edit/{id}', 'edit');
    Route::post('/update', 'update');
    Route::get('/delete/{id}', 'delete');
    Route::get('/search', 'search');
}); 
Route::get('/user/profile', [UserController::class, 'showProfile'])->name('profile');


Route::group([
    'prefix' => 'product',
    'controller' => ProductController::class,
    'as' => 'product.',
], function () {
    Route::get('/list', 'index');
    Route::get('/create', 'create');
    Route::post('/insert', 'insert');
    Route::get('/edit/{id}', 'edit');
    Route::post('/update', 'update');
    Route::get('/delete/{id}', 'delete');
    Route::get('/search', 'search');
    Route::get('/single', 'show');
});


Route::group([
    'prefix' => 'category',
    'controller' => CategoryController::class,
    'as' => 'category.',
], function () {
    Route::get('/list', 'index');
    Route::get('/create', 'create');
    Route::post('/insert', 'insert');
    Route::get('/edit/{id}', 'edit');
    Route::post('/update', 'update');
    Route::get('/delete/{id}', 'delete');
    Route::get('/search', 'search');
});


Route::group([
    'prefix' => 'role',
    'controller' => RoleController::class,
    'as' => 'role.',
], function () {
    Route::get('/list', 'index');
    Route::get('/create', 'create');
    Route::post('/insert', 'insert');
    Route::get('/edit/{id}', 'edit');
    Route::post('/update', 'update');
    Route::get('/delete/{id}', 'delete');
    Route::get('/search', 'search');
});
