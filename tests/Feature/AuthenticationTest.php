<?php

use App\Models\Recipe;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Livewire\Livewire;

pest()->use(RefreshDatabase::class);

test('a visitor can register and is signed in', function () {
    Livewire::test('pages::auth.register')
        ->set('name', 'Jamie Doe')
        ->set('email', 'JAMIE@example.com')
        ->set('password', 'password-123')
        ->set('passwordConfirmation', 'password-123')
        ->call('register')
        ->assertHasNoErrors()
        ->assertRedirect(route('recipes.index'));

    $user = User::where('email', 'jamie@example.com')->firstOrFail();

    $this->assertAuthenticatedAs($user);
    expect(Hash::check('password-123', $user->password))->toBeTrue();
});

test('a visitor can sign in with valid credentials', function () {
    $user = User::factory()->create([
        'email' => 'jamie@example.com',
        'password' => Hash::make('password-123'),
    ]);

    Livewire::test('pages::auth.login')
        ->set('email', 'JAMIE@example.com')
        ->set('password', 'password-123')
        ->call('authenticate')
        ->assertHasNoErrors()
        ->assertRedirect(route('recipes.index'));

    $this->assertAuthenticatedAs($user);
});

test('invalid credentials do not authenticate the visitor', function () {
    User::factory()->create([
        'email' => 'jamie@example.com',
        'password' => Hash::make('password-123'),
    ]);

    Livewire::test('pages::auth.login')
        ->set('email', 'jamie@example.com')
        ->set('password', 'incorrect-password')
        ->call('authenticate')
        ->assertHasErrors('email')
        ->assertSee('Die eingegebenen Anmeldedaten sind ungültig.');

    $this->assertGuest();
});

test('repeated invalid login attempts are rate limited', function () {
    for ($attempt = 0; $attempt < 5; $attempt++) {
        Livewire::test('pages::auth.login')
            ->set('email', 'jamie@example.com')
            ->set('password', 'incorrect-password')
            ->call('authenticate')
            ->assertHasErrors('email');
    }

    Livewire::test('pages::auth.login')
        ->set('email', 'jamie@example.com')
        ->set('password', 'incorrect-password')
        ->call('authenticate')
        ->assertHasErrors('email')
        ->assertSee('Zu viele Anmeldeversuche. Bitte warte eine Minute.');

    $this->assertGuest();
});

test('recipe editing, ingredient management, and favorites require authentication', function () {
    $recipe = Recipe::create(['title' => 'Apfelkuchen']);

    $this->get(route('recipes.create'))->assertRedirectToRoute('login');
    $this->get(route('recipes.edit', $recipe))->assertRedirectToRoute('login');
    $this->get(route('ingredients.index'))->assertRedirectToRoute('login');
    $this->get(route('favorites.index'))->assertRedirectToRoute('login');

    $this->actingAs(User::factory()->create());

    $this->get(route('recipes.create'))->assertOk();
    $this->get(route('recipes.edit', $recipe))->assertOk();
    $this->get(route('ingredients.index'))->assertOk();
    $this->get(route('favorites.index'))->assertOk();
});

test('visitors can browse recipes but cannot delete them', function () {
    $recipe = Recipe::create(['title' => 'Apfelkuchen']);

    $this->get(route('recipes.index'))->assertOk()->assertSee('Apfelkuchen');
    $this->get(route('recipes.show', $recipe))->assertOk()->assertSee('Apfelkuchen');

    Livewire::test('pages::recipes.index')
        ->call('delete', $recipe->id)
        ->assertForbidden();
    Livewire::test('pages::recipes.show', ['recipe' => $recipe])
        ->call('delete')
        ->assertForbidden();

    $this->assertModelExists($recipe);
});

test('an authenticated user can log out', function () {
    $this->actingAs(User::factory()->create());

    $this->post(route('logout'))
        ->assertRedirect(route('recipes.index'));

    $this->assertGuest();
});

test('authenticated users are redirected away from authentication pages', function () {
    $this->actingAs(User::factory()->create());

    $this->get(route('login'))->assertRedirect('/');
    $this->get(route('register'))->assertRedirect('/');
});
