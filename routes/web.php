<?php
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('auth.login');
})->name('login');

Route::get('/cadastro', function () {
    return view('auth.cadastro');
})->name('cadastro');

Route::get('/dashboard', function () {
    return view('dashboard');
})->name('dashboard');

Route::get('/gastos', function () {
    return view('gastos');
})->name('gastos');

Route::get('/gastos/editar', function () {
    return view('editar-gasto');
})->name('editar.gasto');

Route::get('/categorias', function () {
    return view('categorias');
})->name('categorias');

Route::get('/categorias/editar', function () {
    return view('editar-categoria');
})->name('editar.categoria');

Route::get('/perfil', function () {
    return view('perfil');
})->name('perfil');

Route::get('/perfil/editar', function () {
    return view('editar-perfil');
})->name('editar.perfil');