<?php

use Illuminate\Support\Facades\Route;

Route::redirect('/', '/recipes');

Route::livewire('/recipes', 'pages::recipes.index')->name('recipes.index');
Route::livewire('/recipes/create', 'pages::recipes.form')->name('recipes.create');
Route::livewire('/recipes/{recipe}/edit', 'pages::recipes.form')->name('recipes.edit');
Route::livewire('/recipes/{recipe}', 'pages::recipes.show')->name('recipes.show');

Route::livewire('/ingredients', 'pages::ingredients.index')->name('ingredients.index');
