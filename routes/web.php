<?php

use App\Http\Controllers\FilmController;
use Illuminate\Support\Facades\Route;

Route::get('/', [FilmController::class, 'home'])->name('home');
Route::get('/jelajahi', [FilmController::class, 'catalog'])->name('catalog');
Route::get('/tiket', [FilmController::class, 'catalog'])->name('tickets.index');
Route::get('/jajan', [FilmController::class, 'snackCatalog'])->name('snacks.index');
Route::get('/login', [FilmController::class, 'login'])->name('login');
Route::post('/login', [FilmController::class, 'authenticate'])->name('login.authenticate');
Route::post('/logout', [FilmController::class, 'logout'])->name('logout');
Route::get('/film/{film}', [FilmController::class, 'show'])->name('films.show');
Route::get('/pesan/film/{id}', [FilmController::class, 'orderFilm'])->name('order.film');
Route::get('/pesan/menu/{id}', [FilmController::class, 'orderMenu'])->name('order.menu');

Route::get('/admin/dashboard', [FilmController::class, 'dashboard'])->name('admin.dashboard');
Route::get('/admin/films', [FilmController::class, 'index'])->name('admin.films.index');
Route::get('/admin/films/create', [FilmController::class, 'create'])->name('admin.films.create');
Route::post('/admin/films', [FilmController::class, 'store'])->name('admin.films.store');
Route::get('/admin/films/{film}/edit', [FilmController::class, 'edit'])->name('admin.films.edit');
Route::put('/admin/films/{film}', [FilmController::class, 'update'])->name('admin.films.update');
Route::delete('/admin/films/{film}', [FilmController::class, 'destroy'])->name('admin.films.destroy');

Route::get('/admin/menus', [FilmController::class, 'menuIndex'])->name('admin.menus.index');
Route::get('/admin/menus/create', [FilmController::class, 'menuCreate'])->name('admin.menus.create');
Route::post('/admin/menus', [FilmController::class, 'menuStore'])->name('admin.menus.store');
Route::get('/admin/menus/{menu}/edit', [FilmController::class, 'menuEdit'])->name('admin.menus.edit');
Route::put('/admin/menus/{menu}', [FilmController::class, 'menuUpdate'])->name('admin.menus.update');
Route::delete('/admin/menus/{menu}', [FilmController::class, 'menuDestroy'])->name('admin.menus.destroy');

Route::get('/admin/storage-check', [FilmController::class, 'storageCheck'])->name('admin.storage-check');
Route::get('/admin/export-pdf', [FilmController::class, 'exportPdf'])->name('admin.export-pdf');
