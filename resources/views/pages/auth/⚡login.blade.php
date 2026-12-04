<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Livewire\Component;

new class extends Component
{
    public string $email = '';

    public string $password = '';

    public bool $remember = false;

    public function authenticate(): void
    {
        $this->email = Str::lower(trim($this->email));

        $this->validate([
            'email' => ['required', 'email', 'max:255'],
            'password' => ['required', 'string', 'max:255'],
        ]);

        $throttleKey = Str::transliterate($this->email.'|'.request()->ip());

        if (RateLimiter::tooManyAttempts($throttleKey, 5)) {
            throw ValidationException::withMessages([
                'email' => 'Zu viele Anmeldeversuche. Bitte warte eine Minute.',
            ]);
        }

        if (! Auth::attempt(['email' => $this->email, 'password' => $this->password], $this->remember)) {
            RateLimiter::hit($throttleKey, 60);

            throw ValidationException::withMessages([
                'email' => 'Die eingegebenen Anmeldedaten sind ungültig.',
            ]);
        }

        RateLimiter::clear($throttleKey);
        session()->regenerate();

        $this->redirectIntended(route('recipes.index'), navigate: true);
    }
};
?>

<div>
    <section class="mx-auto max-w-lg rounded-3xl border border-stone-200 bg-white p-6 shadow-sm sm:p-8">
        <h1 class="text-2xl font-semibold tracking-tight text-stone-900">Anmelden</h1>
        <p class="mt-2 text-sm text-stone-500">Melde dich an, um Rezepte zu verwalten und Favoriten zu speichern.</p>

        <form wire:submit="authenticate" class="mt-6 space-y-5">
            <div>
                <label for="email" class="label">E-Mail-Adresse</label>
                <input id="email" type="email" wire:model="email" class="input" autocomplete="email" required autofocus>
                @error('email') <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="password" class="label">Passwort</label>
                <input id="password" type="password" wire:model="password" class="input" autocomplete="current-password" required>
                @error('password') <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p> @enderror
            </div>

            <label class="flex items-center gap-2 text-sm text-stone-600">
                <input type="checkbox" wire:model="remember" class="size-4 rounded border-stone-300 text-amber-600 focus:ring-amber-500">
                Angemeldet bleiben
            </label>

            <button type="submit" class="btn-primary w-full" wire:loading.attr="disabled" wire:target="authenticate">Anmelden</button>
        </form>

        <p class="mt-6 text-center text-sm text-stone-600">
            Noch kein Konto?
            <a href="{{ route('register') }}" wire:navigate class="font-semibold text-amber-700 hover:text-amber-800">Konto erstellen</a>
        </p>
    </section>
</div>