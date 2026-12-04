<?php

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Livewire\Component;

new class extends Component
{
    public string $name = '';

    public string $email = '';

    public string $password = '';

    public string $passwordConfirmation = '';

    public function register(): void
    {
        $this->email = Str::lower(trim($this->email));

        $validated = $this->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed:passwordConfirmation'],
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => $validated['password'],
        ]);

        Auth::login($user);
        session()->regenerate();

        $this->redirectRoute('recipes.index', navigate: true);
    }
};
?>

<div>
    <section class="mx-auto max-w-lg rounded-3xl border border-stone-200 bg-white p-6 shadow-sm sm:p-8">
        <h1 class="text-2xl font-semibold tracking-tight text-stone-900">Konto erstellen</h1>
        <p class="mt-2 text-sm text-stone-500">Registriere dich, um Rezepte anzulegen und deine Favoriten zu sammeln.</p>

        <form wire:submit="register" class="mt-6 space-y-5">
            <div>
                <label for="name" class="label">Name</label>
                <input id="name" type="text" wire:model="name" class="input" autocomplete="name" required>
                @error('name') <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="email" class="label">E-Mail-Adresse</label>
                <input id="email" type="email" wire:model="email" class="input" autocomplete="email" required>
                @error('email') <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="password" class="label">Passwort</label>
                <input id="password" type="password" wire:model="password" class="input" autocomplete="new-password" required>
                @error('password') <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="passwordConfirmation" class="label">Passwort bestätigen</label>
                <input id="passwordConfirmation" type="password" wire:model="passwordConfirmation" class="input" autocomplete="new-password" required>
            </div>

            <button type="submit" class="btn-primary w-full" wire:loading.attr="disabled" wire:target="register">Registrieren</button>
        </form>

        <p class="mt-6 text-center text-sm text-stone-600">
            Schon registriert?
            <a href="{{ route('login') }}" wire:navigate class="font-semibold text-amber-700 hover:text-amber-800">Anmelden</a>
        </p>
    </section>
</div>