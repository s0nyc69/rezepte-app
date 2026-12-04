<?php

use App\Models\Ingredient;
use App\Models\Recipe;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;

pest()->use(RefreshDatabase::class);

test('an ingredient can be added from the ingredient library', function () {
    $this->actingAs(User::factory()->create());

    Livewire::test('pages::ingredients.index')
        ->set('newName', 'Kürbiskerne')
        ->call('addIngredient')
        ->assertHasNoErrors();

    expect(Ingredient::where('name', 'Kürbiskerne')->exists())->toBeTrue();
});

test('an ingredient name must be unique', function () {
    $this->actingAs(User::factory()->create());

    Ingredient::create(['name' => 'Mehl']);

    Livewire::test('pages::ingredients.index')
        ->set('newName', 'Mehl')
        ->call('addIngredient')
        ->assertHasErrors(['newName' => 'unique']);
});

test('an ingredient can be renamed', function () {
    $this->actingAs(User::factory()->create());

    $ingredient = Ingredient::create(['name' => 'Möhre']);

    Livewire::test('pages::ingredients.index')
        ->call('startEditing', $ingredient->id)
        ->set('editingName', 'Karotte')
        ->call('saveEditing')
        ->assertHasNoErrors();

    expect($ingredient->refresh()->name)->toBe('Karotte');
});

test('deleting an ingredient detaches it from recipes', function () {
    $this->actingAs(User::factory()->create());

    $recipe = Recipe::create(['title' => 'Karottensuppe']);
    $ingredient = Ingredient::create(['name' => 'Karotte']);

    $recipe->ingredients()->attach($ingredient->id, ['amount' => 3, 'unit' => 'Stück']);

    Livewire::test('pages::ingredients.index')
        ->call('delete', $ingredient->id);

    expect(Ingredient::find($ingredient->id))->toBeNull()
        ->and($recipe->refresh()->ingredients)->toHaveCount(0);
});
