<?php

use App\Models\Ingredient;
use Livewire\Component;

new class extends Component
{
    public string $search = '';

    public string $newName = '';

    public ?int $editingId = null;

    public string $editingName = '';

    public function addIngredient(): void
    {
        $this->newName = trim($this->newName);

        $this->validate([
            'newName' => ['required', 'string', 'max:80', 'unique:ingredients,name'],
        ], [], [
            'newName' => 'Zutat',
        ]);

        Ingredient::create([
            'name' => $this->newName,
        ]);

        $this->newName = '';

        $this->dispatch('notify', message: 'Die Zutat wurde angelegt.');
    }

    public function startEditing(int $ingredientId): void
    {
        $ingredient = Ingredient::findOrFail($ingredientId);

        $this->editingId = $ingredient->id;
        $this->editingName = $ingredient->name;
        $this->resetValidation();
    }

    public function saveEditing(): void
    {
        if ($this->editingId === null) {
            return;
        }

        $this->editingName = trim($this->editingName);

        $this->validate([
            'editingName' => ['required', 'string', 'max:80', 'unique:ingredients,name,'.$this->editingId],
        ], [], [
            'editingName' => 'Zutat',
        ]);

        Ingredient::findOrFail($this->editingId)->update([
            'name' => $this->editingName,
        ]);

        $this->cancelEditing();

        $this->dispatch('notify', message: 'Die Zutat wurde umbenannt.');
    }

    public function cancelEditing(): void
    {
        $this->editingId = null;
        $this->editingName = '';
        $this->resetValidation();
    }

    public function delete(int $ingredientId): void
    {
        $ingredient = Ingredient::findOrFail($ingredientId);
        $ingredient->recipes()->detach();
        $ingredient->delete();

        $this->dispatch('notify', message: 'Die Zutat wurde gelöscht.');
    }

    public function render()
    {
        $ingredients = Ingredient::query()
            ->withCount('recipes')
            ->when($this->search !== '', fn ($query) => $query->where('name', 'like', '%'.$this->search.'%'))
            ->orderBy('name')
            ->get();

        return $this->view([
            'ingredients' => $ingredients,
        ])->title('Zutaten · Kochbuch');
    }
};
?>

<div>
    <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <h1 class="text-3xl font-semibold tracking-tight text-stone-900">Zutaten</h1>
            <p class="mt-1 text-sm text-stone-500">Verwalte deine Zutatenbibliothek. Zutaten werden beim Anlegen eines Rezepts automatisch übernommen.</p>
        </div>

        <div class="relative w-full sm:w-72">
            <svg class="pointer-events-none absolute top-1/2 left-3.5 size-4 -translate-y-1/2 text-stone-400" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                <path fill-rule="evenodd" d="M9 3.5a5.5 5.5 0 1 0 3.42 9.81l3.135 3.135a.75.75 0 1 0 1.06-1.06l-3.134-3.135A5.5 5.5 0 0 0 9 3.5ZM5 9a4 4 0 1 1 8 0 4 4 0 0 1-8 0Z" clip-rule="evenodd" />
            </svg>
            <input type="search" wire:model.live.debounce.300ms="search" placeholder="Zutaten durchsuchen …" class="input pr-4 pl-10" aria-label="Zutaten durchsuchen">
        </div>
    </div>

    <div class="mt-8 grid grid-cols-1 gap-6 lg:grid-cols-[22rem_minmax(0,1fr)]">
        <section class="card h-fit p-6">
            <h2 class="text-base font-semibold text-stone-900">Neue Zutat</h2>
            <p class="mt-1 text-sm text-stone-500">Lege eine Zutat an, die du in deinen Rezepten verwenden möchtest.</p>

            <form wire:submit="addIngredient" class="mt-4">
                <label for="newName" class="label">Name</label>
                <div class="flex gap-2">
                    <input id="newName" type="text" wire:model="newName" placeholder="z. B. Kürbiskerne" class="input">
                    <button type="submit" class="btn-primary shrink-0" wire:loading.attr="disabled" wire:target="addIngredient">
                        <svg class="size-4" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                            <path d="M10 3a1 1 0 0 1 1 1v5h5a1 1 0 1 1 0 2h-5v5a1 1 0 1 1-2 0v-5H4a1 1 0 1 1 0-2h5V4a1 1 0 0 1 1-1Z" />
                        </svg>
                        Hinzufügen
                    </button>
                </div>
                @error('newName') <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p> @enderror
            </form>
        </section>

        <section class="card overflow-hidden">
            <div class="flex items-center justify-between gap-4 border-b border-stone-100 px-6 py-4">
                <h2 class="text-base font-semibold text-stone-900">Alle Zutaten</h2>
                <span class="rounded-full bg-stone-100 px-2.5 py-1 text-xs font-semibold text-stone-600">{{ $ingredients->count() }}</span>
            </div>

            @if ($ingredients->isEmpty())
                <div class="px-6 py-14 text-center">
                    <p class="text-sm text-stone-500">
                        {{ $search !== '' ? 'Keine Zutaten für diesen Suchbegriff gefunden.' : 'Noch keine Zutaten vorhanden. Lege links deine erste Zutat an.' }}
                    </p>
                </div>
            @else
                <ul class="divide-y divide-stone-100">
                    @foreach ($ingredients as $ingredient)
                        <li class="flex flex-wrap items-center gap-3 px-6 py-3.5" wire:key="ingredient-row-{{ $ingredient->id }}">
                            @if ($editingId === $ingredient->id)
                                <form wire:submit="saveEditing" class="flex min-w-0 flex-1 flex-wrap items-center gap-2">
                                    <input type="text" wire:model="editingName" class="input max-w-xs" aria-label="Zutat umbenennen">
                                    <button type="submit" class="btn-primary !px-4 !py-2">Speichern</button>
                                    <button type="button" wire:click="cancelEditing" class="btn-ghost !px-4 !py-2">Abbrechen</button>
                                    @error('editingName') <p class="w-full text-sm text-red-600">{{ $message }}</p> @enderror
                                </form>
                            @else
                                <div class="min-w-0 flex-1">
                                    <p class="truncate text-sm font-medium text-stone-800">{{ $ingredient->name }}</p>
                                    <p class="mt-0.5 text-xs text-stone-500">
                                        In {{ $ingredient->recipes_count }} {{ $ingredient->recipes_count === 1 ? 'Rezept' : 'Rezepten' }} verwendet
                                    </p>
                                </div>

                                <button type="button" wire:click="startEditing({{ $ingredient->id }})" class="btn-ghost size-9 !p-0" aria-label="Zutat umbenennen">
                                    <svg class="size-4" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                        <path d="m5.433 13.917 1.262-3.155A4 4 0 0 1 7.58 9.42l6.92-6.918a2.121 2.121 0 0 1 3 3l-6.92 6.918c-.383.383-.84.685-1.343.886l-3.154 1.262a.5.5 0 0 1-.65-.65Z" />
                                        <path d="M3.5 5.75c0-.69.56-1.25 1.25-1.25H10A.75.75 0 0 0 10 3H4.75A2.75 2.75 0 0 0 2 5.75v9.5A2.75 2.75 0 0 0 4.75 18h9.5A2.75 2.75 0 0 0 17 15.25V10a.75.75 0 0 0-1.5 0v5.25c0 .69-.56 1.25-1.25 1.25h-9.5c-.69 0-1.25-.56-1.25-1.25v-9.5Z" />
                                    </svg>
                                </button>

                                <div
                                    x-data="{ confirmDelete: false }"
                                    class="inline-flex"
                                >
                                    <button type="button" @click="confirmDelete = true" class="btn-ghost size-9 !p-0 text-red-600 hover:bg-red-50 hover:text-red-700" aria-label="Zutat löschen">
                                        <svg class="size-4" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                            <path fill-rule="evenodd" d="M8.75 1A2.75 2.75 0 0 0 6 3.75v.443c-.795.077-1.584.176-2.365.298a.75.75 0 1 0 .23 1.482l.149-.022.841 10.518A2.75 2.75 0 0 0 7.596 19h4.807a2.75 2.75 0 0 0 2.742-2.53l.841-10.52.149.023a.75.75 0 0 0 .23-1.482A41.03 41.03 0 0 0 14 4.193V3.75A2.75 2.75 0 0 0 11.25 1h-2.5ZM10 4c.84 0 1.673.025 2.5.075V3.75c0-.69-.56-1.25-1.25-1.25h-2.5c-.69 0-1.25.56-1.25 1.25v.325C8.327 4.025 9.16 4 10 4ZM8.58 7.72a.75.75 0 0 0-1.5.06l.3 7.5a.75.75 0 1 0 1.5-.06l-.3-7.5Zm4.34.06a.75.75 0 1 0-1.5-.06l-.3 7.5a.75.75 0 1 0 1.5.06l.3-7.5Z" clip-rule="evenodd" />
                                        </svg>
                                    </button>

                                    <template x-teleport="body">
                                        <div x-show="confirmDelete" x-cloak x-transition.opacity class="fixed inset-0 z-50 flex items-center justify-center bg-stone-950/40 p-4 backdrop-blur-sm" @keydown.escape.window="confirmDelete = false">
                                            <div class="w-full max-w-md rounded-3xl bg-white p-6 shadow-xl" @click.outside="confirmDelete = false">
                                                <h3 class="text-lg font-semibold text-stone-900">Zutat löschen?</h3>
                                                <p class="mt-2 text-sm text-stone-500">
                                                    „{{ $ingredient->name }}“ wird aus {{ $ingredient->recipes_count }} {{ $ingredient->recipes_count === 1 ? 'Rezept' : 'Rezepten' }} entfernt und anschließend gelöscht.
                                                </p>
                                                <div class="mt-6 flex justify-end gap-3">
                                                    <button type="button" class="btn-secondary" @click="confirmDelete = false">Abbrechen</button>
                                                    <button type="button" class="btn-danger" wire:click="delete({{ $ingredient->id }})" @click="confirmDelete = false">Löschen</button>
                                                </div>
                                            </div>
                                        </div>
                                    </template>
                                </div>
                            @endif
                        </li>
                    @endforeach
                </ul>
            @endif
        </section>
    </div>
</div>
