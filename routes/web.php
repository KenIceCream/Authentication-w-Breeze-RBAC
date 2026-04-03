<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

use Illuminate\Http\Request;

Route::get('/dashboard', function (Request $request) {

    if ($request->user()->role === 'admin') {
        return redirect('/admin/dashboard');
    }

    return redirect('/user/dashboard');

})->middleware(['auth'])->name('dashboard');


//admin
Route::middleware(['auth','role:admin'])->group(function () {
    Route::get('/admin/dashboard', function () {
        return view('admin-dashboard', ['role' => 'admin']);
    });
});

//user
Route::middleware(['auth','role:user'])->group(function () {
    Route::get('/user/dashboard', function () {
        return view('user-dashboard', ['role' => 'user']);
    });
});

require __DIR__.'/auth.php';
