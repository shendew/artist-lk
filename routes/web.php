<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ArtistController;


Route::get('/welcome', function () {
    return view('welcome');
})->name('welcome');
Route::get('/logout',[UserController::class,'logout'])->name('logout');


Route::middleware('guest')->group(function(){
    
    Route::get('/login',[UserController::class,'showLogin'])->name('show.login');
    Route::get('/register',[UserController::class,'showRegister'])->name('show.register');
    Route::post('/login',[UserController::class,'login'])->name('login');
    Route::post('/register',[UserController::class,'register'])->name('register');
});



Route::middleware('auth')->group(function(){
    Route::get('/', [ArtistController::class,'index'])->name('dashboard');
    Route::get('/artist/create',[ArtistController::class,'create'])->name('artist.create');
    Route::post('/artist/store',[ArtistController::class,'store'])->name('artist.store');
    Route::get('/artist/{id}',[ArtistController::class,'show'])->name('artist.show');
    Route::delete('/artist/{artist}',[ArtistController::class,'delete'])->name('artist.delete');

});

//->middleware('auth') --- IGNORE ---


