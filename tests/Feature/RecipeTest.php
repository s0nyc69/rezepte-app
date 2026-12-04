<?php

use App\Models\Ingredient;
use App\Models\Recipe;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;

pest()->use(RefreshDatabase::class);

test('a recipe can be created with ingredients', function () {
    $this->actingAs(User::factory()->create());

    Livewire::test('pages::recipes.form')
        ->set('title', 'Testpasta')
        ->set('description', 'Eine schnelle Pasta.')
        ->set('servings', '2')
        ->set('prepTimeMinutes', '20')
        ->set('ingredients', [
            ['name' => 'Spaghetti', 'amount' => '250', 'unit' => 'g'],
            ['name' => 'Tomaten', 'amount' => '3', 'unit' => 'Stück'],
        ])
        ->call('save')
        ->assertHasNoErrors();

    $recipe = Recipe::where('title', 'Testpasta')->firstOrFail();

    expect($recipe->servings)->toBe(2)
        ->and($recipe->prep_time_minutes)->toBe(20)
        ->and($recipe->ingredients)->toHaveCount(2)
        ->and((float) $recipe->ingredients->firstWhere('name', 'Spaghetti')->pivot->amount)->toBe(250.0)
        ->and($recipe->ingredients->firstWhere('name', 'Spaghetti')->pivot->unit)->toBe('g');
});

test('a recipe requires a title and valid ingredients', function () {
    $this->actingAs(User::factory()->create());

    Livewire::test('pages::recipes.form')
        ->set('title', '')
        ->set('ingredients', [
            ['name' => '', 'amount' => '0', 'unit' => ''],
        ])
        ->call('save')
        ->assertHasErrors([
            'title' => 'required',
            'ingredients.0.name' => 'required',
            'ingredients.0.amount' => 'gt',
        ]);
});

test('a recipe image is stored on the public disk', function () {
    $this->actingAs(User::factory()->create());

    Storage::fake('public');

    Livewire::test('pages::recipes.form')
        ->set('title', 'Rezept mit Bild')
        ->set('ingredients', [
            ['name' => 'Mehl', 'amount' => '200', 'unit' => 'g'],
        ])
        ->set('image', UploadedFile::fake()->image('rezept.jpg'))
        ->call('save')
        ->assertHasNoErrors();

    $recipe = Recipe::where('title', 'Rezept mit Bild')->firstOrFail();

    expect($recipe->image_path)->not->toBeNull();
    Storage::disk('public')->assertExists($recipe->image_path);
});

test('a recipe can be updated and its ingredients are synced', function () {
    $this->actingAs(User::factory()->create());

    $recipe = Recipe::create([
        'title' => 'Altes Rezept',
        'description' => 'Alt.',
    ]);

    $oldIngredient = Ingredient::create(['name' => 'Zucker']);
    $newIngredient = Ingredient::create(['name' => 'Honig']);

    $recipe->ingredients()->attach($oldIngredient->id, ['amount' => 100, 'unit' => 'g']);

    Livewire::test('pages::recipes.form', ['recipe' => $recipe])
        ->set('title', 'Neues Rezept')
        ->set('ingredients', [
            ['name' => 'Honig', 'amount' => '2', 'unit' => 'EL'],
        ])
        ->call('save')
        ->assertHasNoErrors();

    $recipe->refresh();

    expect($recipe->title)->toBe('Neues Rezept')
        ->and($recipe->ingredients)->toHaveCount(1)
        ->and($recipe->ingredients->first()->name)->toBe('Honig')
        ->and((float) $recipe->ingredients->first()->pivot->amount)->toBe(2.0);
});

test('deleting a recipe removes it and its stored image', function () {
    $this->actingAs(User::factory()->create());

    Storage::fake('public');

    $imagePath = UploadedFile::fake()->image('alt.jpg')->store('recipes', 'public');

    $recipe = Recipe::create([
        'title' => 'Zu löschen',
        'image_path' => $imagePath,
    ]);

    Storage::disk('public')->assertExists($imagePath);

    Livewire::test('pages::recipes.index')
        ->call('delete', $recipe->id);

    expect(Recipe::find($recipe->id))->toBeNull();
    Storage::disk('public')->assertMissing($imagePath);
});

test('recipes can be searched by title', function () {
    Recipe::create(['title' => 'Apfelkuchen']);
    Recipe::create(['title' => 'Zitronenpasta']);

    Livewire::test('pages::recipes.index')
        ->set('search', 'Apfel')
        ->assertSee('Apfelkuchen')
        ->assertDontSee('Zitronenpasta');
});
