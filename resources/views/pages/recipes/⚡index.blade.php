<?php

use App\Models\Recipe;
use Illuminate\Support\Facades\Storage;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

new class extends Component
{
    use WithPagination;

    #[Url]
    public string $search = '';

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function clearSearch(): void
    {
        $this->search = '';
        $this->resetPage();
    }

    public function delete(int $recipeId): void
    {
        abort_unless(auth()->check(), 403);

        $recipe = Recipe::findOrFail($recipeId);

        if ($recipe->image_path) {
            Storage::disk('public')->delete($recipe->image_path);
        }

        $recipe->delete();

        $this->dispatch('notify', message: 'Das Rezept wurde gelöscht.');
    }

    public function render()
    {
        $recipes = Recipe::query()
            ->withCount('ingredients')
            ->when($this->search !== '', function ($query): void {
                $query->where(function ($query): void {
                    $query->where('title', 'like', '%'.$this->search.'%')
                        ->orWhere('description', 'like', '%'.$this->search.'%');
                });
            })
            ->latest()
            ->paginate(9);

        return $this->view([
            'recipes' => $recipes,
            'totalRecipes' => Recipe::count(),
        ])->title('Rezepte · Kochbuch');
    }
};
?>

<div>
    <section class="relative overflow-hidden rounded-[2rem] border border-amber-100 bg-gradient-to-br from-amber-50 via-orange-50 to-rose-50 px-6 py-10 sm:px-10 sm:py-12">
        <div class="absolute -top-16 -right-10 size-56 rounded-full bg-amber-200/40 blur-3xl" aria-hidden="true"></div>
        <div class="absolute -bottom-20 left-1/3 size-56 rounded-full bg-rose-200/30 blur-3xl" aria-hidden="true"></div>

        <div class="relative flex flex-col gap-8 lg:flex-row lg:items-end lg:justify-between">
            <div class="max-w-2xl">
                <span class="inline-flex items-center gap-2 rounded-full border border-amber-200 bg-white/70 px-3 py-1 text-xs font-semibold tracking-wide text-amber-800 uppercase">
                    <svg class="size-3.5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                        <path d="M10 2.5c.345 0 .654.235.742.57l.56 2.13 2.128.56a.75.75 0 0 1 0 1.48l-2.128.56-.56 2.13a.75.75 0 0 1-1.484 0l-.56-2.13-2.13-.56a.75.75 0 0 1 0-1.48l2.13-.56.56-2.13A.75.75 0 0 1 10 2.5Z" />
                    </svg>
                    Deine Rezeptsammlung
                </span>
                <h1 class="mt-4 text-4xl font-semibold tracking-tight text-stone-900 sm:text-5xl">
                    Was kochst du heute?
                </h1>
                <p class="mt-3 max-w-xl text-base text-stone-600">
                    Sammele deine Lieblingsrezepte, verwalte Zutaten und Mengen und lade ein Foto zu jedem Gericht hoch.
                </p>
            </div>

            <div class="flex shrink-0 items-center gap-3">
                <div class="rounded-2xl border border-white/80 bg-white/70 px-4 py-3 text-center shadow-sm backdrop-blur">
                    <p class="text-2xl font-semibold text-stone-900">{{ $totalRecipes }}</p>
                    <p class="text-xs font-medium tracking-wide text-stone-500 uppercase">{{ $totalRecipes === 1 ? 'Rezept' : 'Rezepte' }}</p>
                </div>
                @auth
                    <a href="{{ route('recipes.create') }}" wire:navigate class="btn-primary h-full">
                        <svg class="size-5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                            <path d="M10 3a1 1 0 0 1 1 1v5h5a1 1 0 1 1 0 2h-5v5a1 1 0 0 1-2 0v-5H4a1 1 0 1 1 0-2h5V4a1 1 0 0 1 1-1Z" />
                        </svg>
                        Rezept hinzufügen
                    </a>
                @endauth
            </div>
        </div>
    </section>

    <div class="mt-8 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h2 class="text-xl font-semibold tracking-tight text-stone-900">Alle Rezepte</h2>
            <p class="mt-1 text-sm text-stone-500">
                @if ($search !== '')
                    {{ $recipes->total() }} Treffer für „{{ $search }}“
                @else
                    Stöbere durch deine gesammelten Gerichte.
                @endif
            </p>
        </div>

        <div class="relative w-full sm:w-72">
            <svg class="pointer-events-none absolute top-1/2 left-3.5 size-4 -translate-y-1/2 text-stone-400" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                <path fill-rule="evenodd" d="M9 3.5a5.5 5.5 0 1 0 3.42 9.81l3.135 3.135a.75.75 0 1 0 1.06-1.06l-3.134-3.135A5.5 5.5 0 0 0 9 3.5ZM5 9a4 4 0 1 1 8 0 4 4 0 0 1-8 0Z" clip-rule="evenodd" />
            </svg>
            <input
                type="search"
                wire:model.live.debounce.300ms="search"
                placeholder="Rezepte durchsuchen …"
                class="input pr-10 pl-10"
                aria-label="Rezepte durchsuchen"
            >
            @if ($search !== '')
                <button type="button" wire:click="clearSearch" class="absolute top-1/2 right-3 -translate-y-1/2 text-stone-400 hover:text-stone-700" aria-label="Suche zurücksetzen">
                    <svg class="size-4" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                        <path d="M6.28 5.22a.75.75 0 0 0-1.06 1.06L8.94 10l-3.72 3.72a.75.75 0 1 0 1.06 1.06L10 11.06l3.72 3.72a.75.75 0 1 0 1.06-1.06L11.06 10l3.72-3.72a.75.75 0 0 0-1.06-1.06L10 8.94 6.28 5.22Z" />
                    </svg>
                </button>
            @endif
        </div>
    </div>

    @if ($recipes->isEmpty())
        <div class="card mt-6 flex flex-col items-center justify-center px-6 py-16 text-center">
            <span class="flex size-16 items-center justify-center rounded-full bg-amber-100 text-amber-700">
                <svg class="size-8" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M4 10h16" />
                    <path d="M5 10v8a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2v-8" />
                    <path d="M8 7a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v3H8V7Z" />
                </svg>
            </span>
            <h3 class="mt-4 text-lg font-semibold text-stone-900">
                {{ $search !== '' ? 'Keine passenden Rezepte gefunden' : 'Noch keine Rezepte vorhanden' }}
            </h3>
            <p class="mt-1 max-w-sm text-sm text-stone-500">
                {{ $search !== '' ? 'Probiere einen anderen Suchbegriff oder setze die Suche zurück.' : 'Lege dein erstes Rezept an und füge die passenden Zutaten hinzu.' }}
            </p>
            @if ($search !== '')
                <button type="button" wire:click="clearSearch" class="btn-secondary mt-5">Suche zurücksetzen</button>
            @elseif (auth()->check())
                <a href="{{ route('recipes.create') }}" wire:navigate class="btn-primary mt-5">Erstes Rezept anlegen</a>
            @else
                <a href="{{ route('login') }}" wire:navigate class="btn-primary mt-5">Anmelden, um Rezepte anzulegen</a>
            @endif
        </div>
    @else
        @php
            $gradients = [
                'from-amber-100 via-orange-50 to-rose-100',
                'from-emerald-100 via-lime-50 to-amber-100',
                'from-sky-100 via-indigo-50 to-rose-100',
                'from-rose-100 via-pink-50 to-amber-100',
            ];
        @endphp

        <div class="mt-6 grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3">
            @foreach ($recipes as $recipe)
                <article
                    class="card group flex flex-col overflow-hidden transition duration-200 hover:-translate-y-0.5 hover:shadow-md"
                    x-data="{ confirmDelete: false }"
                    wire:key="recipe-{{ $recipe->id }}"
                >
                    <a href="{{ route('recipes.show', $recipe) }}" wire:navigate class="relative block h-48 overflow-hidden bg-stone-100">
                        @if ($recipe->image_url)
                            <img src="{{ $recipe->image_url }}" alt="{{ $recipe->title }}" class="h-full w-full object-cover transition duration-300 group-hover:scale-[1.03]">
                        @else
                            <div class="flex h-full w-full items-center justify-center bg-gradient-to-br {{ $gradients[$recipe->id % count($gradients)] }}">
                                <span class="text-5xl opacity-80">🍽️</span>
                            </div>
                        @endif

                        @if ($recipe->prep_time_minutes)
                            <span class="absolute top-3 right-3 inline-flex items-center gap-1 rounded-full bg-white/90 px-2.5 py-1 text-xs font-semibold text-stone-700 shadow-sm backdrop-blur">
                                <svg class="size-3.5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                    <path fill-rule="evenodd" d="M10 18a8 8 0 1 0 0-16 8 8 0 0 0 0 16Zm.75-13a.75.75 0 0 0-1.5 0v5c0 .199.079.39.22.53l3 3a.75.75 0 1 0 1.06-1.06l-2.78-2.78V5Z" clip-rule="evenodd" />
                                </svg>
                                {{ $recipe->prep_time_minutes }} Min.
                            </span>
                        @endif
                    </a>

                    <div class="flex flex-1 flex-col p-5">
                        <div class="flex items-start justify-between gap-3">
                            <h3 class="text-lg leading-snug font-semibold tracking-tight text-stone-900">
                                <a href="{{ route('recipes.show', $recipe) }}" wire:navigate class="hover:text-amber-700">{{ $recipe->title }}</a>
                            </h3>
                        </div>

                        <p class="mt-2 line-clamp-2 flex-1 text-sm text-stone-500">
                            {{ $recipe->description ?: 'Keine Beschreibung hinterlegt.' }}
                        </p>

                        <div class="mt-4 flex items-center gap-4 text-xs font-medium text-stone-500">
                            <span class="inline-flex items-center gap-1.5">
                                <svg class="size-4 text-stone-400" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                    <path d="M10 2a.75.75 0 0 1 .75.75v1.5h2.5a2.25 2.25 0 0 1 2.25 2.25v.5H4.5v-.5A2.25 2.25 0 0 1 6.75 4.25h2.5v-1.5A.75.75 0 0 1 10 2Z" />
                                    <path fill-rule="evenodd" d="M4.5 8.25h11v6.5a2.25 2.25 0 0 1-2.25 2.25h-6.5a2.25 2.25 0 0 1-2.25-2.25v-6.5Zm3 2.25a.75.75 0 0 0 0 1.5h5a.75.75 0 0 0 0-1.5h-5Z" clip-rule="evenodd" />
                                </svg>
                                {{ $recipe->ingredients_count }} {{ $recipe->ingredients_count === 1 ? 'Zutat' : 'Zutaten' }}
                            </span>
                            @if ($recipe->servings)
                                <span class="inline-flex items-center gap-1.5">
                                    <svg class="size-4 text-stone-400" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                        <path d="M7 8a3 3 0 1 0 0-6 3 3 0 0 0 0 6ZM14.5 9a2.5 2.5 0 1 0 0-5 2.5 2.5 0 0 0 0 5ZM1.615 16.428a1.224 1.224 0 0 1-.569-1.175 6.002 6.002 0 0 1 11.908 0c.058.467-.172.92-.57 1.174A9.953 9.953 0 0 1 7 18a9.953 9.953 0 0 1-5.385-1.572ZM14.5 16h-.106c.07-.297.088-.611.048-.933a7.47 7.47 0 0 0-1.588-3.755 4.502 4.502 0 0 1 5.874 2.636.818.818 0 0 1-.36.98A7.465 7.465 0 0 1 14.5 16Z" />
                                    </svg>
                                    {{ $recipe->servings }} {{ $recipe->servings === 1 ? 'Portion' : 'Portionen' }}
                                </span>
                            @endif
                        </div>

                        <div class="mt-5 flex items-center justify-between border-t border-stone-100 pt-4">
                            <a href="{{ route('recipes.show', $recipe) }}" wire:navigate class="text-sm font-semibold text-amber-700 hover:text-amber-800">
                                Rezept ansehen
                            </a>

                            @auth
                                <div class="flex items-center gap-1">
                                    <a href="{{ route('recipes.edit', $recipe) }}" wire:navigate class="btn-ghost size-9 !p-0" aria-label="Rezept bearbeiten">
                                        <svg class="size-4" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                            <path d="m5.433 13.917 1.262-3.155A4 4 0 0 1 7.58 9.42l6.92-6.918a2.121 2.121 0 0 1 3 3l-6.92 6.918c-.383.383-.84.685-1.343.886l-3.154 1.262a.5.5 0 0 1-.65-.65Z" />
                                            <path d="M3.5 5.75c0-.69.56-1.25 1.25-1.25H10A.75.75 0 0 0 10 3H4.75A2.75 2.75 0 0 0 2 5.75v9.5A2.75 2.75 0 0 0 4.75 18h9.5A2.75 2.75 0 0 0 17 15.25V10a.75.75 0 0 0-1.5 0v5.25c0 .69-.56 1.25-1.25 1.25h-9.5c-.69 0-1.25-.56-1.25-1.25v-9.5Z" />
                                        </svg>
                                    </a>
                                    <button type="button" @click="confirmDelete = true" class="btn-ghost size-9 !p-0 text-red-600 hover:bg-red-50 hover:text-red-700" aria-label="Rezept löschen">
                                        <svg class="size-4" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                            <path fill-rule="evenodd" d="M8.75 1A2.75 2.75 0 0 0 6 3.75v.443c-.795.077-1.584.176-2.365.298a.75.75 0 1 0 .23 1.482l.149-.022.841 10.518A2.75 2.75 0 0 0 7.596 19h4.807a2.75 2.75 0 0 0 2.742-2.53l.841-10.52.149.023a.75.75 0 0 0 .23-1.482A41.03 41.03 0 0 0 14 4.193V3.75A2.75 2.75 0 0 0 11.25 1h-2.5ZM10 4c.84 0 1.673.025 2.5.075V3.75c0-.69-.56-1.25-1.25-1.25h-2.5c-.69 0-1.25.56-1.25 1.25v.325C8.327 4.025 9.16 4 10 4ZM8.58 7.72a.75.75 0 0 0-1.5.06l.3 7.5a.75.75 0 1 0 1.5-.06l-.3-7.5Zm4.34.06a.75.75 0 1 0-1.5-.06l-.3 7.5a.75.75 0 1 0 1.5.06l.3-7.5Z" clip-rule="evenodd" />
                                        </svg>
                                    </button>
                                </div>
                            @endauth
                        </div>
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
                                    <button type="button" class="btn-danger" wire:click="delete({{ $recipe->id }})" @click="confirmDelete = false">
                                        Löschen
                                    </button>
                                </div>
                            </div>
                        </div>
                    </template>
                    @endauth
                </article>
            @endforeach
        </div>

        @if ($recipes->hasPages())
            <div class="mt-8">
                {{ $recipes->links() }}
            </div>
        @endif
    @endif
</div>
