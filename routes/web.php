<?php

use App\Http\Controllers\Admin\MenuController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\HomeController;
use App\Models\Menu;
use App\Models\User;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Schema;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/katalog', [HomeController::class, 'katalog'])->name('katalog.index');

Route::get('/storage/{path}', function ($path) {
    abort_if(str_contains($path, '..'), 403);
    $fullPath = storage_path('app/public/' . $path);
    if (file_exists($fullPath)) {
        return response()->file($fullPath);
    }
    $menu = Menu::where('gambar', $path)->first();
    if ($menu && $menu->gambar_data && str_contains($menu->gambar_data, ';base64,')) {
        [$meta, $base64] = explode(';base64,', $menu->gambar_data, 2);
        $mime = str_replace('data:', '', $meta) ?: 'image/jpeg';

        return response(base64_decode($base64), 200)
            ->header('Content-Type', $mime)
            ->header('Cache-Control', 'public, max-age=86400');
    }

    abort(404);
})->where('path', '.*');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/admin', function () {
        $menus = Menu::orderBy('level_pedas')->get();
        $users = User::latest()->get();

        return view('web.app.admin.admin-app', compact('menus', 'users'));
    })->name('admin.dashboard');

    Route::post('/admin/users', [UserController::class, 'store'])->name('admin.users.store');
    Route::put('/admin/users/{id}', [UserController::class, 'update'])->name('admin.users.update');
    Route::delete('/admin/users/{id}', [UserController::class, 'destroy'])->name('admin.users.destroy');
    Route::get('/admin/users/pdf', [UserController::class, 'exportPdf'])->name('admin.users.pdf');

    Route::post('/admin/menus', [MenuController::class, 'store'])->name('admin.menus.store');
    Route::put('/admin/menus/{id}', [MenuController::class, 'update'])->name('admin.menus.update');
    Route::delete('/admin/menus/{id}', [MenuController::class, 'destroy'])->name('admin.menus.destroy');
    Route::get('/admin/menus/pdf', [MenuController::class, 'exportPdf'])->name('admin.menus.pdf');
});