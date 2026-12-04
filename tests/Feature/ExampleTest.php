<?php

use Illuminate\Foundation\Testing\RefreshDatabase;

pest()->use(RefreshDatabase::class);

test('the application redirects to the recipe index', function () {
    $this->get('/')->assertRedirect(route('recipes.index'));
});

test('the recipes index page is accessible', function () {
    $this->get(route('recipes.index'))
        ->assertOk()
        ->assertSee('Alle Rezepte');
});
