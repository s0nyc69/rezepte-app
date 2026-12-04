<?php

use App\Models\Recipe;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;

pest()->use(RefreshDatabase::class);

test('a logged in user can save and remove personal recipe favorites', function () {
    $user = User::factory()->create();
    $otherUser = User::factory()->create();
    $recipe = Recipe::create(['title' => 'Apfelkuchen']);
    $otherUserRecipe = Recipe::create(['title' => 'Zitronenpasta']);
    $otherUser->favoriteRecipes()->attach($otherUserRecipe);

    Livewire::actingAs($user)
        ->test('pages::recipes.show', ['recipe' => $recipe])
        ->call('toggleFavorite')
        ->assertDispatched('notify');

    $this->assertDatabaseHas('recipe_user', [
        'user_id' => $user->id,
        'recipe_id' => $recipe->id,
    ]);

    Livewire::actingAs($user)
        ->test('pages::favorites')
        ->assertSee('Apfelkuchen')
        ->assertDontSee('Zitronenpasta')
        ->call('removeFavorite', $recipe->id)
        ->assertDispatched('notify');

    $this->assertDatabaseMissing('recipe_user', [
        'user_id' => $user->id,
        'recipe_id' => $recipe->id,
    ]);
});

test('a visitor cannot add a recipe to favorites', function () {
    $recipe = Recipe::create(['title' => 'Apfelkuchen']);

    Livewire::test('pages::recipes.show', ['recipe' => $recipe])
        ->call('toggleFavorite')
        ->assertForbidden();

    $this->assertDatabaseMissing('recipe_user', [
        'recipe_id' => $recipe->id,
    ]);
});
