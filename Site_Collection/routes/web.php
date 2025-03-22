<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\AdminController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CollectionController;
use App\Http\Controllers\TrocController;
use App\Http\Controllers\ObjetController;
use App\Http\Controllers\MessageController;
use App\Http\Controllers\ConversationController;


Route::get('/', function () {
    if (Auth::check()) {
		return view('index');
    }
	return view('welcome');
})->name('home');

// afficher image
Route::get('image/{filename}', [ObjetController::class, 'showImage'])
     ->name('image.show')
     ->middleware('auth');

// route pour visibiliter
Route::patch('/collection/{collection}/visibility', [CollectionController::class, 'updateVisibility'])
    ->name('collection.updateVisibility')
    ->middleware('auth');

Route::post('collection/{collection}/objet/{objet}/authentifier', [ObjetController::class, 'authentifier'])
    ->name('collection.objet.authentifier');

//pour le troc 
Route::post('conversation/{conversation}/troc/selectCollections', [TrocController::class, 'selectCollections'])->name('conversation.troc.selectCollections_create');
Route::patch('conversation/{conversation}/troc/{troc}/selectCollections', [TrocController::class, 'selectCollections'])->name('conversation.troc.selectCollections');


Route::resource('admin', AdminController::class)->missing(function() { return redirect('error'); });
Route::resource('collection', CollectionController::class)->missing(function() { return redirect('error'); });
Route::resource('collection.objet', ObjetController::class)->missing(function() { return redirect('error'); });
Route::resource('conversation', ConversationController::class)->middleware('auth')->missing(function() { return redirect('error'); });
Route::resource('conversation.message', MessageController::class)->middleware('auth')->missing(function() { return redirect('error'); });
Route::resource('conversation.troc', TrocController::class)->missing(function() { return redirect('error'); });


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
