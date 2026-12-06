<?php
use App\Http\Controllers\AuthController;
use App\Http\Controllers\WebsiteController;
use Illuminate\Support\Facades\Route;
Route::get('/',fn()=>view('welcome'))->name('home');
Route::get('/login',[AuthController::class,'loginForm'])->name('login');Route::post('/login',[AuthController::class,'login'])->middleware('throttle:8,1');
Route::get('/register',[AuthController::class,'registerForm'])->name('register');Route::post('/register',[AuthController::class,'register'])->middleware('throttle:5,1');Route::post('/logout',[AuthController::class,'logout'])->middleware('auth')->name('logout');
Route::middleware('auth')->group(function(){Route::get('/dashboard',[WebsiteController::class,'index'])->name('dashboard');Route::get('/websites/new',[WebsiteController::class,'create'])->name('sites.create');Route::post('/websites',[WebsiteController::class,'store'])->name('sites.store');Route::get('/websites/{site}/edit',[WebsiteController::class,'edit'])->name('sites.edit');Route::put('/websites/{site}',[WebsiteController::class,'update'])->name('sites.update');Route::post('/websites/{site}/regenerate',[WebsiteController::class,'regenerate'])->name('sites.regenerate');Route::post('/websites/{site}/publish',[WebsiteController::class,'publish'])->name('sites.publish');});
Route::get('/s/{slug}',[WebsiteController::class,'publicSite'])->name('public.site');Route::get('/s/{slug}/media/{index}',[WebsiteController::class,'image'])->whereNumber('index')->name('public.site.media');
