<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\AdminController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CollectionController;
use App\Http\Controllers\ObjetController;



Route::get('/', function () {
    if (Auth::check()) {
        $user = Auth::user();
		// if ($user->hasRole('manager') || $user->hasRole('caviste')) {       pour gerer les pages en fonction des roles
		return view('index');
    }
	return view('welcome');
})->name('home');

Route::get('/collection/{collection}/objets', [ObjetController::class, 'index'])->name('objets.index');

Route::resource('admin', AdminController::class)->missing(function() { return redirect('error'); });
Route::resource('collection', CollectionController::class)->missing(function() { return redirect('error'); });
Route::resource('collection.objet', ObjetController::class)->shallow();



Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::fallback(function () {
    return view('error');
  })->name('error');

require __DIR__.'/auth.php';
