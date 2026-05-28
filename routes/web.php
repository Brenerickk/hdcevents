<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Auth\SocialiteController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ReportController;

// Rota pública - Home
Route::get('/', function () {
    return view('index');
})->name('home');

// Rotas de autenticação
Route::middleware('guest')->group(function () {
    // Login
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);

    // Registro
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);

    // OAuth Google (opcional)
    Route::get('/auth/google', [SocialiteController::class, 'redirectToGoogle'])->name('google.login');
    Route::get('/auth/google/callback', [SocialiteController::class, 'handleGoogleCallback'])->name('google.callback');
});

// Rotas autenticadas - Dashboard
Route::middleware('auth')->group(function () {
    // Dashboard Principal
    Route::get('/dashboard', function () {
        return view('dashboard.index');
    })->name('dashboard');

    // Produtos - Resource Controller
    Route::resource('produtos', ProductController::class);

    // Vendas
    Route::get('/vendas', function () {
        return view('dashboard.vendas');
    })->name('vendas.index');

    Route::post('/vendas', function () {
        // Criar venda
    })->name('vendas.store');

    // Relatórios - Apenas Admin
    Route::middleware('role:admin')->group(function () {
        Route::get('/relatorios', function () {
            return view('dashboard.relatorio');
        })->name('relatorio.index');

        // Gerar Relatório de Lucro em PDF
        Route::get('/relatorios/lucro/pdf', [ReportController::class, 'profitReport'])->name('report.profit.pdf');

        // Gerar Nota Fiscal em PDF
        Route::get('/relatorios/nota-fiscal/pdf', [ReportController::class, 'invoiceReport'])->name('report.invoice.pdf');

        // Fiscal
        Route::get('/fiscal', function () {
            return view('dashboard.fiscal');
        })->name('fiscal.index');

        Route::post('/fiscal', function () {
            // Emitir NF-e
        })->name('fiscal.store');
    });

    // Logout
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});

Route::get('/contato', function () {
    return view('contato');
});