<?php

use App\Models\Recipe;
use Illuminate\Support\Facades\Storage;
use Livewire\Component;

new class extends Component
{
    public Recipe $recipe;

    public function mount(Recipe $recipe): void
    {
        $this->recipe = $recipe->load('ingredients');
    }

    public function delete(): void
    {
        abort_unless(auth()->check(), 403);

        if ($this->recipe->image_path) {
            Storage::disk('public')->delete($this->recipe->image_path);
        }

        $this->recipe->delete();

        session()->flash('status', 'Das Rezept wurde gelöscht.');

        $this->redirect(route('recipes.index'), navigate: true);
    }

    public function toggleFavorite(): void
    {
        abort_unless(auth()->check(), 403);

        $changes = auth()->user()->favoriteRecipes()->toggle($this->recipe->id);

        $this->dispatch(
            'notify',
            message: $changes['attached'] !== []
                ? 'Das Rezept wurde zu deinen Favoriten hinzugefügt.'
                : 'Das Rezept wurde aus deinen Favoriten entfernt.',
        );
    }

    public function render()
    {
        return $this->view([
            'recipe' => $this->recipe,
            'isFavorite' => auth()->user()?->favoriteRecipes()->whereKey($this->recipe->id)->exists() ?? false,
        ])->title($this->recipe->title.' · Kochbuch');
    }
};
?>

<div x-data="{ confirmDelete: false }">
    <div class="mb-6 flex flex-wrap items-center justify-between gap-4">
        <a href="{{ route('recipes.index') }}" wire:navigate class="inline-flex items-center gap-1.5 text-sm font-medium text-stone-500 transition hover:text-stone-800">
            <svg class="size-4" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                <path fill-rule="evenodd" d="M17 10a.75.75 0 0 1-.75.75H5.612l4.158 3.96a.75.75 0 1 1-1.04 1.08l-5.5-5.25a.75.75 0 0 1 0-1.08l5.5-5.25a.75.75 0 1 1 1.04 1.08L5.612 9.25H16.25A.75.75 0 0 1 17 10Z" clip-rule="evenodd" />
            </svg>
            Alle Rezepte
        </a>

        @auth
            <div class="flex items-center gap-2">
                <button type="button" wire:click="toggleFavorite" class="btn-secondary">
                    <span aria-hidden="true">{{ $isFavorite ? '♥' : '♡' }}</span>
                    {{ $isFavorite ? 'Favorit entfernen' : 'Zu Favoriten' }}
                </button>
                <a href="{{ route('recipes.edit', $recipe) }}" wire:navigate class="btn-secondary">
                    <svg class="size-4" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                        <path d="m5.433 13.917 1.262-3.155A4 4 0 0 1 7.58 9.42l6.92-6.918a2.121 2.121 0 0 1 3 3l-6.92 6.918c-.383.383-.84.685-1.343.886l-3.154 1.262a.5.5 0 0 1-.65-.65Z" />
                        <path d="M3.5 5.75c0-.69.56-1.25 1.25-1.25H10A.75.75 0 0 0 10 3H4.75A2.75 2.75 0 0 0 2 5.75v9.5A2.75 2.75 0 0 0 4.75 18h9.5A2.75 2.75 0 0 0 17 15.25V10a.75.75 0 0 0-1.5 0v5.25c0 .69-.56 1.25-1.25 1.25h-9.5c-.69 0-1.25-.56-1.25-1.25v-9.5Z" />
                    </svg>
                    Bearbeiten
                </a>
                <button type="button" @click="confirmDelete = true" class="btn-ghost text-red-600 hover:bg-red-50 hover:text-red-700">
                    <svg class="size-4" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                        <path fill-rule="evenodd" d="M8.75 1A2.75 2.75 0 0 0 6 3.75v.443c-.795.077-1.584.176-2.365.298a.75.75 0 1 0 .23 1.482l.149-.022.841 10.518A2.75 2.75 0 0 0 7.596 19h4.807a2.75 2.75 0 0 0 2.742-2.53l.841-10.52.149.023a.75.75 0 0 0 .23-1.482A41.03 41.03 0 0 0 14 4.193V3.75A2.75 2.75 0 0 0 11.25 1h-2.5ZM10 4c.84 0 1.673.025 2.5.075V3.75c0-.69-.56-1.25-1.25-1.25h-2.5c-.69 0-1.25.56-1.25 1.25v.325C8.327 4.025 9.16 4 10 4ZM8.58 7.72a.75.75 0 0 0-1.5.06l.3 7.5a.75.75 0 1 0 1.5-.06l-.3-7.5Zm4.34.06a.75.75 0 1 0-1.5-.06l-.3 7.5a.75.75 0 1 0 1.5.06l.3-7.5Z" clip-rule="evenodd" />
                    </svg>
                    Löschen
                </button>
            </div>
        @endauth
    </div>

    <div class="grid grid-cols-1 gap-6 lg:grid-cols-[minmax(0,1fr)_20rem]">
        <div class="space-y-6">
            <section class="card overflow-hidden">
                <div class="relative h-64 bg-stone-100 sm:h-80">
                    @if ($recipe->image_url)
                        <img src="{{ $recipe->image_url }}" alt="{{ $recipe->title }}" class="h-full w-full object-cover">
                    @else
                        <div class="flex h-full w-full items-center justify-center bg-gradient-to-br from-amber-100 via-orange-50 to-rose-100">
                            <span class="text-7xl opacity-80">🍽️</span>
                        </div>
                    @endif
                </div>

                <div class="p-6 sm:p-8">
                    <h1 class="text-3xl font-semibold tracking-tight text-stone-900 sm:text-4xl">{{ $recipe->title }}</h1>

                    @if ($recipe->description)
                        <p class="mt-3 text-base leading-relaxed text-stone-600">{{ $recipe->description }}</p>
                    @endif

                    <div class="mt-5 flex flex-wrap items-center gap-2 text-sm">
                        @if ($recipe->prep_time_minutes)
                            <span class="inline-flex items-center gap-1.5 rounded-full bg-amber-50 px-3 py-1.5 font-medium text-amber-800">
                                <svg class="size-4" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                    <path fill-rule="evenodd" d="M10 18a8 8 0 1 0 0-16 8 8 0 0 0 0 16Zm.75-13a.75.75 0 0 0-1.5 0v5c0 .199.079.39.22.53l3 3a.75.75 0 1 0 1.06-1.06l-2.78-2.78V5Z" clip-rule="evenodd" />
                                </svg>
                                {{ $recipe->prep_time_minutes }} Minuten
                            </span>
                        @endif
                        @if ($recipe->servings)
                            <span class="inline-flex items-center gap-1.5 rounded-full bg-stone-100 px-3 py-1.5 font-medium text-stone-700">
                                <svg class="size-4" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                    <path d="M7 8a3 3 0 1 0 0-6 3 3 0 0 0 0 6ZM14.5 9a2.5 2.5 0 1 0 0-5 2.5 2.5 0 0 0 0 5ZM1.615 16.428a1.224 1.224 0 0 1-.569-1.175 6.002 6.002 0 0 1 11.908 0c.058.467-.172.92-.57 1.174A9.953 9.953 0 0 1 7 18a9.953 9.953 0 0 1-5.385-1.572ZM14.5 16h-.106c.07-.297.088-.611.048-.933a7.47 7.47 0 0 0-1.588-3.755 4.502 4.502 0 0 1 5.874 2.636.818.818 0 0 1-.36.98A7.465 7.465 0 0 1 14.5 16Z" />
                                </svg>
                                {{ $recipe->servings }} {{ $recipe->servings === 1 ? 'Portion' : 'Portionen' }}
                            </span>
                        @endif
                        <span class="inline-flex items-center gap-1.5 rounded-full bg-stone-100 px-3 py-1.5 font-medium text-stone-700">
                            {{ $recipe->ingredients->count() }} {{ $recipe->ingredients->count() === 1 ? 'Zutat' : 'Zutaten' }}
                        </span>
                    </div>
                </div>
            </section>

            <section class="card p-6 sm:p-8">
                <h2 class="text-xl font-semibold tracking-tight text-stone-900">Zutaten</h2>
                <p class="mt-1 text-sm text-stone-500">Hake ab, was du schon im Einkaufswagen hast.</p>

                <ul class="mt-5 divide-y divide-stone-100" x-data="{ checked: [] }">
                    @foreach ($recipe->ingredients as $ingredient)
                        @php
                            $amount = rtrim(rtrim(number_format((float) $ingredient->pivot->amount, 2, '.', ''), '0'), '.');
                            $amount = str_replace('.', ',', $amount);
                        @endphp
                        <li class="flex items-center gap-3 py-3" wire:key="show-ingredient-{{ $ingredient->id }}">
                            <input
                                type="checkbox"
                                id="ingredient-checkbox-{{ $ingredient->id }}"
                                class="size-4.5 rounded border-stone-300 text-amber-600 accent-amber-600 focus:ring-amber-500"
                            >
                            <label for="ingredient-checkbox-{{ $ingredient->id }}" class="flex flex-1 cursor-pointer items-center justify-between gap-4 text-sm text-stone-700">
                                <span>{{ $ingredient->name }}</span>
                                <span class="shrink-0 font-medium text-stone-500">
                                    {{ $amount }}{{ $ingredient->pivot->unit ? ' '.$ingredient->pivot->unit : '' }}
                                </span>
                            </label>
                        </li>
                    @endforeach
                </ul>
            </section>
            <section class="card p-6 sm:p-8">
                <h2 class="text-xl font-semibold tracking-tight text-stone-900">Zubereitung</h2>

                @if ($recipe->instructions)
                    <div class="mt-4 space-y-3 text-sm leading-relaxed text-stone-600">
                        {!! nl2br(e($recipe->instructions)) !!}
                    </div>
                @else
                    <p class="mt-4 text-sm text-stone-500">Für dieses Rezept sind noch keine Zubereitungsschritte hinterlegt.</p>
                @endif
            </section>
        </div>

        <aside class="space-y-6">
            <section class="card p-6">
                <h2 class="text-base font-semibold text-stone-900">Auf einen Blick</h2>

                <dl class="mt-4 space-y-3 text-sm">
                    <div class="flex items-center justify-between gap-4">
                        <dt class="text-stone-500">Zubereitungszeit</dt>
                        <dd class="font-medium text-stone-800">{{ $recipe->prep_time_minutes ? $recipe->prep_time_minutes.' Min.' : '–' }}</dd>
                    </div>
                    <div class="flex items-center justify-between gap-4">
                        <dt class="text-stone-500">Portionen</dt>
                        <dd class="font-medium text-stone-800">{{ $recipe->servings ?: '–' }}</dd>
                    </div>
                    <div class="flex items-center justify-between gap-4">
                        <dt class="text-stone-500">Zutaten</dt>
                        <dd class="font-medium text-stone-800">{{ $recipe->ingredients->count() }}</dd>
                    </div>
                    <div class="flex items-center justify-between gap-4">
                        <dt class="text-stone-500">Angelegt</dt>
                        <dd class="font-medium text-stone-800">{{ $recipe->created_at->format('d.m.Y') }}</dd>
                    </div>
                </dl>
            </section>

            <section class="rounded-3xl border border-amber-200 bg-amber-50/70 p-6">
                <p class="text-sm font-semibold text-amber-900">Guten Appetit!</p>
                <p class="mt-1 text-sm text-amber-800/80">Kleine Abweichungen machen jedes Rezept zu deinem eigenen.</p>
            </section>
        </aside>
    </div>

    @auth
    <template x-teleport="body">
        <div
            x-show="confirmDelete"
            x-cloak
            x-transition.opacity
            class="fixed inset-0 z-50 flex items-center justify-center bg-stone-950/40 p-4 backdrop-blur-sm"
            @keydown.escape.window="confirmDelete = false"
        >
            <div class="w-full max-w-md rounded-3xl bg-white p-6 shadow-xl" @click.outside="confirmDelete = false">
                <div class="flex size-12 items-center justify-center rounded-2xl bg-red-100 text-red-600">
                    <svg class="size-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M12 9v4m0 4h.01M10.29 3.86 1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0Z" />
                    </svg>
                </div>
                <h3 class="mt-4 text-lg font-semibold text-stone-900">Rezept löschen?</h3>
                <p class="mt-2 text-sm text-stone-500">
                    „{{ $recipe->title }}“ wird dauerhaft entfernt. Diese Aktion kann nicht rückgängig gemacht werden.
                </p>
                <div class="mt-6 flex justify-end gap-3">
                    <button type="button" class="btn-secondary" @click="confirmDelete = false">Abbrechen</button>
                    <button type="button" class="btn-danger" wire:click="delete">Löschen</button>
                </div>
            </div>
        </div>
    </template>
    @endauth
</div>
