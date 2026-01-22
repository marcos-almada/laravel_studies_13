<?php

use App\Http\Controllers\MainController;
use App\Livewire\Counter;
use App\Livewire\FullPageComponent;
use Illuminate\Support\Facades\Route;

Route::get('/', [MainController::class, 'index']);
Route::get('/clientes', [MainController::class, 'Showclients']);

Route::get('/full-page-component', FullPageComponent::class);

Route::get('/full-page/{number1}/{number2}', FullPageComponent::class);

// Route::get('/counter', Counter::class);
