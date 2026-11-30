<?php


use App\Http\Controllers\ArmadaController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DriverController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ArmadaController;
use App\Http\Controllers\AuthController;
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

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Hak akses baca (admin & user)
Route::get('/', [ArmadaController::class, 'index'])->name('armada.index');
Route::post('/armada/store', [ArmadaController::class, 'store'])->name('armada.store');
Route::get('/armada/edit/{id}', [ArmadaController::class, 'edit'])->name('armada.edit');
Route::post('/armada/update/{id}', [ArmadaController::class, 'update'])->name('armada.update');
Route::get('/armada/destroy/{id}', [ArmadaController::class, 'destroy'])->name('armada.delete');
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

    // Rute modul armada dilindungi middleware 'auth'
    Route::get('/armada', [ArmadaController::class, 'index'])->name('armada.index');

    // Hak akses tulis/CRUD (khusus admin)
    Route::middleware('admin')->group(function () {
        Route::get('/armada/create', [ArmadaController::class, 'create'])->name('armada.create');
        Route::post('/armada', [ArmadaController::class, 'store'])->name('armada.store');
        Route::post('/armada/store', [ArmadaController::class, 'store']);
        Route::get('/armada/{id}/edit', [ArmadaController::class, 'edit'])->name('armada.edit');
        Route::put('/armada/{id}', [ArmadaController::class, 'update'])->name('armada.update');
        Route::patch('/armada/{id}', [ArmadaController::class, 'update']);
        Route::delete('/armada/{id}', [ArmadaController::class, 'destroy'])->name('armada.destroy');
        Route::match(['get', 'delete'], '/armada/{id}/delete', [ArmadaController::class, 'destroy'])->name('armada.delete');
    });

    Route::get('/armada/{id}', function () {
        return redirect()->route('armada.index');
    });

    Route::put('/armada/{id}', [ArmadaController::class, 'update'])->name('armada.update');
    Route::patch('/armada/{id}', [ArmadaController::class, 'update']);
    Route::delete('/armada/{id}', [ArmadaController::class, 'destroy'])->name('armada.destroy');
    Route::match(['get', 'delete'], '/armada/{id}/delete', [ArmadaController::class, 'destroy'])->name('armada.delete');

    // Rute modul driver dilindungi middleware 'auth'
    Route::resource('driver', DriverController::class);
});