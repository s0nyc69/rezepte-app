<?php

use App\Models\Recipe;
use Livewire\Component;
use Livewire\WithPagination;

new class extends Component
{
    use WithPagination;

    public function removeFavorite(int $recipeId): void
    {
        $recipe = Recipe::findOrFail($recipeId);

        auth()->user()->favoriteRecipes()->detach($recipe);

        $this->dispatch('notify', message: 'Das Rezept wurde aus deinen Favoriten entfernt.');
    }

    public function render()
    {
        $recipes = auth()->user()->favoriteRecipes()
            ->withCount('ingredients')
            ->latest('recipe_user.created_at')
            ->paginate(9);

        return $this->view([
            'recipes' => $recipes,
        ])->title('Meine Favoriten · Kochbuch');
    }
};
?>

<div>
    <div>
        <h1 class="text-3xl font-semibold tracking-tight text-stone-900">Meine Favoriten</h1>
        <p class="mt-1 text-sm text-stone-500">Hier findest du die Rezepte, die du dir gemerkt hast.</p>
    </div>

    @if ($recipes->isEmpty())
        <section class="card mt-6 flex flex-col items-center px-6 py-16 text-center">
            <span class="flex size-16 items-center justify-center rounded-full bg-rose-100 text-rose-600" aria-hidden="true">
                <span class="text-3xl">♡</span>
            </span>
            <h2 class="mt-4 text-lg font-semibold text-stone-900">Noch keine Favoriten</h2>
            <p class="mt-1 max-w-sm text-sm text-stone-500">Öffne ein Rezept und füge es mit dem Herz zu deiner Favoritenliste hinzu.</p>
            <a href="{{ route('recipes.index') }}" wire:navigate class="btn-primary mt-5">Rezepte entdecken</a>
        </section>
    @else
        <div class="mt-6 grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3">
            @foreach ($recipes as $recipe)
                <article class="card flex flex-col overflow-hidden" wire:key="favorite-{{ $recipe->id }}">
                    <a href="{{ route('recipes.show', $recipe) }}" wire:navigate class="flex flex-1 flex-col p-5">
                        <h2 class="text-lg font-semibold tracking-tight text-stone-900">{{ $recipe->title }}</h2>
                        <p class="mt-2 line-clamp-3 flex-1 text-sm text-stone-500">{{ $recipe->description ?: 'Keine Beschreibung hinterlegt.' }}</p>
                        <p class="mt-4 text-xs font-medium text-stone-500">
                            {{ $recipe->ingredients_count }} {{ $recipe->ingredients_count === 1 ? 'Zutat' : 'Zutaten' }}
                        </p>
                    </a>
                    <div class="flex items-center justify-between border-t border-stone-100 px-5 py-4">
                        <a href="{{ route('recipes.show', $recipe) }}" wire:navigate class="text-sm font-semibold text-amber-700 hover:text-amber-800">Rezept ansehen</a>
                        <button type="button" wire:click="removeFavorite({{ $recipe->id }})" class="btn-ghost text-sm text-rose-700 hover:bg-rose-50">
                            Entfernen
                        </button>
                    </div>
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