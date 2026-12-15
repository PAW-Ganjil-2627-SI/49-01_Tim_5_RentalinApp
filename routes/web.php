<?php

use App\Http\Controllers\ArmadaController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DriverController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect('/login');
});

// Rute untuk pengguna yang belum login (guest)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

// Rute untuk pengguna yang sudah login (auth)
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/logout', [AuthController::class, 'logout']);

    // Hak akses baca armada (admin & user)
    Route::get('/armada', [ArmadaController::class, 'index'])->name('armada.index');

    // Hak akses tulis/CRUD armada (khusus admin)
    Route::middleware('admin')->group(function () {
        Route::get('/armada/create', [ArmadaController::class, 'create'])->name('armada.create');
        Route::post('/armada', [ArmadaController::class, 'store'])->name('armada.store');
        Route::post('/armada/store', [ArmadaController::class, 'store']);
        Route::get('/armada/{id}/edit', [ArmadaController::class, 'edit'])->name('armada.edit');
        Route::get('/armada/edit/{id}', [ArmadaController::class, 'edit']);
        Route::put('/armada/{id}', [ArmadaController::class, 'update'])->name('armada.update');
        Route::patch('/armada/{id}', [ArmadaController::class, 'update']);
        Route::post('/armada/update/{id}', [ArmadaController::class, 'update']);
        Route::delete('/armada/{id}', [ArmadaController::class, 'destroy'])->name('armada.destroy');
        Route::match(['get', 'delete'], '/armada/{id}/delete', [ArmadaController::class, 'destroy'])->name('armada.delete');
        Route::get('/armada/destroy/{id}', [ArmadaController::class, 'destroy']);
    });

    Route::get('/armada/{id}', function () {
        return redirect()->route('armada.index');
    });

    // Rute modul driver dilindungi middleware 'auth'
    Route::resource('driver', DriverController::class);
});

// Endpoint API untuk praktikum deployment
Route::get('/api/armada', function () {
    return \App\Models\Armada::all();
});

// Endpoint API untuk praktikum deployment
Route::get('/api/drivers', function () {
    return \App\Models\Driver::all();
});

// Endpoint API untuk praktikum deployment
Route::get('/api/paket-rentals', function () {
    return \App\Models\PaketRental::all();
});