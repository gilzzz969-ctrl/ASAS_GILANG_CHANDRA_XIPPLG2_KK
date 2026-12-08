<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\JurusanController;

Route::get('/', [JurusanController::class, 'index'])->name('dashboard');
Route::get('/guru', [JurusanController::class, 'guru'])->name('guru.index');
Route::get('/guru/{id}', function ($id) {
    return redirect()->route('guru.index');
})->whereNumber('id');
Route::post('/guru', [JurusanController::class, 'storeGuru'])->name('guru.store');
Route::put('/guru/{id}', [JurusanController::class, 'updateGuru'])->whereNumber('id')->name('guru.update');
Route::get('/about', [JurusanController::class, 'about'])->name('about');

Route::get('/login', function (Request $request) {
    if ($request->session()->get('is_admin')) {
        return redirect()->route('guru.index');
    }
    return view('auth.login');
})->name('login');

Route::post('/login', function (Request $request) {
    $credentials = $request->validate([
        'username' => 'required|string',
        'password' => 'required|string',
    ]);

    if ($credentials['username'] === 'admin' && $credentials['password'] === 'admin123') {
        $request->session()->put('is_admin', true);
        return redirect()->route('guru.index')->with('success', 'Berhasil login sebagai Admin. Fitur tambah & edit data guru kini aktif.');
    }

    return back()->withErrors([
        'username' => 'Username atau password admin tidak sesuai.',
    ])->withInput();
})->name('login.post');

Route::post('/logout', function (Request $request) {
    $request->session()->forget('is_admin');
    return redirect()->route('guru.index')->with('success', 'Anda telah keluar dari mode Admin.');
})->name('logout');