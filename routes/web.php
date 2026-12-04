<?php

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/recipes');

Route::livewire('/recipes', 'pages::recipes.index')->name('recipes.index');

Route::middleware('guest')->group(function (): void {
    Route::livewire('/login', 'pages::auth.login')->name('login');
    Route::livewire('/register', 'pages::auth.register')->name('register');
});

Route::middleware('auth')->group(function (): void {
    Route::livewire('/recipes/create', 'pages::recipes.form')->name('recipes.create');
    Route::livewire('/recipes/{recipe}/edit', 'pages::recipes.form')->name('recipes.edit');
    Route::livewire('/ingredients', 'pages::ingredients.index')->name('ingredients.index');
    Route::livewire('/favorites', 'pages::favorites')->name('favorites.index');

    Route::post('/logout', function (Request $request): RedirectResponse {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('recipes.index');
    })->name('logout');
});

Route::livewire('/recipes/{recipe}', 'pages::recipes.show')->name('recipes.show');
