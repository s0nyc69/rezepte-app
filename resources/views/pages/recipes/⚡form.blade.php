<?php

use App\Models\Ingredient;
use App\Models\Recipe;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Livewire\Attributes\Locked;
use Livewire\Component;
use Livewire\WithFileUploads;

new class extends Component
{
    use WithFileUploads;

    #[Locked]
    public ?Recipe $recipe = null;

    public string $title = '';

    public string $description = '';

    public string $instructions = '';

    public string $servings = '';

    public string $prepTimeMinutes = '';

    public ?string $existingImage = null;

    public bool $removeExistingImage = false;

    /** @var \Livewire\Features\SupportFileUploads\TemporaryUploadedFile|null */
    public $image = null;

    /**
     * @var array<int, array{name: string, amount: string, unit: string}>
     */
    public array $ingredients = [];

    public function mount(?Recipe $recipe = null): void
    {
        if ($recipe !== null) {
            $this->recipe = $recipe;
            $this->title = $recipe->title;
            $this->description = $recipe->description ?? '';
            $this->instructions = $recipe->instructions ?? '';
            $this->servings = $recipe->servings !== null ? (string) $recipe->servings : '';
            $this->prepTimeMinutes = $recipe->prep_time_minutes !== null ? (string) $recipe->prep_time_minutes : '';
            $this->existingImage = $recipe->image_path;

            $this->ingredients = $recipe->ingredients
                ->map(fn (Ingredient $ingredient): array => [
                    'name' => $ingredient->name,
                    'amount' => $this->formatAmount((float) $ingredient->pivot->amount),
                    'unit' => (string) ($ingredient->pivot->unit ?? ''),
                ])
                ->all();
        }

        if ($this->ingredients === []) {
            $this->addIngredient();
        }
    }

    public function render()
    {
        return $this->view()->title(
            $this->recipe !== null ? 'Rezept bearbeiten · Kochbuch' : 'Neues Rezept · Kochbuch'
        );
    }

    public function addIngredient(): void
    {
        $this->ingredients[] = [
            'name' => '',
            'amount' => '',
            'unit' => '',
        ];
    }

    public function removeIngredient(int $index): void
    {
        unset($this->ingredients[$index]);

        $this->ingredients = array_values($this->ingredients);

        if ($this->ingredients === []) {
            $this->addIngredient();
        }
    }

    public function removeImage(): void
    {
        $this->removeExistingImage = true;
        $this->image = null;
        $this->resetValidation('image');
    }

    public function save()
    {
        $this->ingredients = array_map(function (array $ingredient): array {
            return [
                'name' => trim((string) $ingredient['name']),
                'amount' => str_replace(',', '.', trim((string) $ingredient['amount'])),
                'unit' => trim((string) ($ingredient['unit'] ?? '')),
            ];
        }, $this->ingredients);

        $this->validate();

        $previousImage = $this->recipe?->image_path;

        $recipe = DB::transaction(function (): Recipe {
            $data = [
                'title' => trim($this->title),
                'description' => trim($this->description) !== '' ? trim($this->description) : null,
                'instructions' => trim($this->instructions) !== '' ? trim($this->instructions) : null,
                'servings' => $this->servings !== '' ? (int) $this->servings : null,
                'prep_time_minutes' => $this->prepTimeMinutes !== '' ? (int) $this->prepTimeMinutes : null,
            ];

            if ($this->image !== null) {
                $data['image_path'] = $this->image->store('recipes', 'public');
            } elseif ($this->removeExistingImage) {
                $data['image_path'] = null;
            }

            if ($this->recipe !== null) {
                $this->recipe->update($data);
                $recipe = $this->recipe->refresh();
            } else {
                $recipe = Recipe::create($data);
            }

            $ingredientsToSync = [];

            foreach ($this->ingredients as $ingredientRow) {
                $ingredient = Ingredient::firstOrCreate([
                    'name' => $ingredientRow['name'],
                ]);

                $ingredientsToSync[$ingredient->id] = [
                    'amount' => (float) $ingredientRow['amount'],
                    'unit' => $ingredientRow['unit'] !== '' ? $ingredientRow['unit'] : null,
                ];
            }

            $recipe->ingredients()->sync($ingredientsToSync);

            return $recipe;
        });

        if ($previousImage !== null && ($this->image !== null || $this->removeExistingImage)) {
            Storage::disk('public')->delete($previousImage);
        }

        session()->flash('status', $this->recipe !== null
            ? 'Das Rezept wurde aktualisiert.'
            : 'Das Rezept wurde gespeichert.');

        return $this->redirect(route('recipes.show', $recipe), navigate: true);
    }

    /**
     * @return array<string, array<int, string>>
     */
    protected function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:120'],
            'description' => ['nullable', 'string', 'max:1000'],
            'instructions' => ['nullable', 'string', 'max:5000'],
            'servings' => ['nullable', 'integer', 'min:1', 'max:100'],
            'prepTimeMinutes' => ['nullable', 'integer', 'min:1', 'max:1440'],
            'image' => ['nullable', 'image', 'max:5120'],
            'ingredients' => ['required', 'array', 'min:1'],
            'ingredients.*.name' => ['required', 'string', 'max:80', 'distinct'],
            'ingredients.*.amount' => ['required', 'numeric', 'gt:0', 'max:999999'],
            'ingredients.*.unit' => ['nullable', 'string', 'max:30'],
        ];
    }

    /**
     * @return array<string, string>
     */
    protected function validationAttributes(): array
    {
        return [
            'title' => 'Titel',
            'description' => 'Beschreibung',
            'instructions' => 'Zubereitung',
            'servings' => 'Portionen',
            'prepTimeMinutes' => 'Zubereitungszeit',
            'image' => 'Bild',
            'ingredients' => 'Zutaten',
            'ingredients.*.name' => 'Zutat',
            'ingredients.*.amount' => 'Menge',
            'ingredients.*.unit' => 'Einheit',
        ];
    }

    private function formatAmount(float $amount): string
    {
        return rtrim(rtrim(number_format($amount, 2, '.', ''), '0'), '.');
    }
};
?>

<div>
    <div class="mb-6">
        <a href="{{ $recipe !== null ? route('recipes.show', $recipe) : route('recipes.index') }}" wire:navigate class="inline-flex items-center gap-1.5 text-sm font-medium text-stone-500 transition hover:text-stone-800">
            <svg class="size-4" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                <path fill-rule="evenodd" d="M17 10a.75.75 0 0 1-.75.75H5.612l4.158 3.96a.75.75 0 1 1-1.04 1.08l-5.5-5.25a.75.75 0 0 1 0-1.08l5.5-5.25a.75.75 0 1 1 1.04 1.08L5.612 9.25H16.25A.75.75 0 0 1 17 10Z" clip-rule="evenodd" />
            </svg>
            {{ $recipe !== null ? 'Zurück zum Rezept' : 'Zurück zu allen Rezepten' }}
        </a>

        <h1 class="mt-3 text-3xl font-semibold tracking-tight text-stone-900">
            {{ $recipe !== null ? 'Rezept bearbeiten' : 'Neues Rezept' }}
        </h1>
        <p class="mt-1 text-sm text-stone-500">
            Fülle die Angaben aus, füge Zutaten mit Mengen hinzu und lade ein appetitliches Foto hoch.
        </p>
    </div>

    <form wire:submit="save" class="grid grid-cols-1 gap-6 lg:grid-cols-[minmax(0,1fr)_22rem]">
        <div class="space-y-6">
            <section class="card p-6">
                <h2 class="text-base font-semibold text-stone-900">Grundlagen</h2>
                <p class="mt-1 text-sm text-stone-500">Gib deinem Rezept einen Namen und beschreibe kurz, was es besonders macht.</p>

                <div class="mt-5 space-y-4">
                    <div>
                        <label for="title" class="label">Titel <span class="text-red-500">*</span></label>
                        <input id="title" type="text" wire:model="title" placeholder="z. B. Cremige Tomaten-Pasta" class="input" autocomplete="off">
                        @error('title') <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="description" class="label">Kurzbeschreibung</label>
                        <textarea id="description" wire:model="description" rows="3" placeholder="Was macht dieses Rezept besonders?" class="input resize-none"></textarea>
                        @error('description') <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>
                </div>
            </section>

            <section class="card p-6">
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <div>
                        <h2 class="text-base font-semibold text-stone-900">Zutaten</h2>
                        <p class="mt-1 text-sm text-stone-500">Menge, Einheit und Name – füge so viele Zutaten hinzu, wie du brauchst.</p>
                    </div>
                    <button type="button" wire:click="addIngredient" class="btn-secondary">
                        <svg class="size-4" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                            <path d="M10 3a1 1 0 0 1 1 1v5h5a1 1 0 1 1 0 2h-5v5a1 1 0 1 1-2 0v-5H4a1 1 0 1 1 0-2h5V4a1 1 0 0 1 1-1Z" />
                        </svg>
                        Zutat hinzufügen
                    </button>
                </div>

                @error('ingredients') <p class="mt-3 text-sm text-red-600">{{ $message }}</p> @enderror

                <div class="mt-5 space-y-3">
                    @foreach ($ingredients as $index => $ingredient)
                        <div class="grid grid-cols-1 gap-3 rounded-2xl border border-stone-200 bg-stone-50/70 p-3 sm:grid-cols-[minmax(0,1fr)_7rem_8rem_auto] sm:items-start" wire:key="ingredient-{{ $index }}">
                            <div>
                                <label class="sr-only" for="ingredient-name-{{ $index }}">Zutat</label>
                                <input
                                    id="ingredient-name-{{ $index }}"
                                    type="text"
                                    wire:model="ingredients.{{ $index }}.name"
                                    list="ingredient-suggestions"
                                    placeholder="Zutat"
                                    class="input"
                                    autocomplete="off"
                                >
                                @error("ingredients.{$index}.name") <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p> @enderror
                            </div>

                            <div>
                                <label class="sr-only" for="ingredient-amount-{{ $index }}">Menge</label>
                                <input
                                    id="ingredient-amount-{{ $index }}"
                                    type="text"
                                    inputmode="decimal"
                                    wire:model="ingredients.{{ $index }}.amount"
                                    placeholder="Menge"
                                    class="input"
                                    autocomplete="off"
                                >
                                @error("ingredients.{$index}.amount") <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p> @enderror
                            </div>

                            <div>
                                <label class="sr-only" for="ingredient-unit-{{ $index }}">Einheit</label>
                                <input
                                    id="ingredient-unit-{{ $index }}"
                                    type="text"
                                    wire:model="ingredients.{{ $index }}.unit"
                                    list="unit-suggestions"
                                    placeholder="Einheit"
                                    class="input"
                                    autocomplete="off"
                                >
                                @error("ingredients.{$index}.unit") <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p> @enderror
                            </div>

                            <button
                                type="button"
                                wire:click="removeIngredient({{ $index }})"
                                class="btn-ghost size-10 justify-self-start !p-0 text-stone-400 hover:bg-red-50 hover:text-red-600 sm:justify-self-end"
                                aria-label="Zutat entfernen"
                            >
                                <svg class="size-4" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                    <path fill-rule="evenodd" d="M8.75 1A2.75 2.75 0 0 0 6 3.75v.443c-.795.077-1.584.176-2.365.298a.75.75 0 1 0 .23 1.482l.149-.022.841 10.518A2.75 2.75 0 0 0 7.596 19h4.807a2.75 2.75 0 0 0 2.742-2.53l.841-10.52.149.023a.75.75 0 0 0 .23-1.482A41.03 41.03 0 0 0 14 4.193V3.75A2.75 2.75 0 0 0 11.25 1h-2.5ZM10 4c.84 0 1.673.025 2.5.075V3.75c0-.69-.56-1.25-1.25-1.25h-2.5c-.69 0-1.25.56-1.25 1.25v.325C8.327 4.025 9.16 4 10 4ZM8.58 7.72a.75.75 0 0 0-1.5.06l.3 7.5a.75.75 0 1 0 1.5-.06l-.3-7.5Zm4.34.06a.75.75 0 1 0-1.5-.06l-.3 7.5a.75.75 0 1 0 1.5.06l.3-7.5Z" clip-rule="evenodd" />
                                </svg>
                            </button>
                        </div>
                    @endforeach
                </div>

                <datalist id="ingredient-suggestions">
                    @foreach (\App\Models\Ingredient::orderBy('name')->pluck('name') as $suggestion)
                        <option value="{{ $suggestion }}"></option>
                    @endforeach
                </datalist>
                <datalist id="unit-suggestions">
                    <option value="g"></option>
                    <option value="kg"></option>
                    <option value="ml"></option>
                    <option value="l"></option>
                    <option value="EL"></option>
                    <option value="TL"></option>
                    <option value="Stück"></option>
                    <option value="Zehen"></option>
                    <option value="Scheiben"></option>
                    <option value="Bund"></option>
                    <option value="Zweige"></option>
                    <option value="Prise"></option>
                    <option value="Packung"></option>
                </datalist>
            </section>

            <section class="card p-6">
                <h2 class="text-base font-semibold text-stone-900">Zubereitung</h2>
                <p class="mt-1 text-sm text-stone-500">Schritt für Schritt zum fertigen Gericht.</p>
                <textarea id="instructions" wire:model="instructions" rows="10" placeholder="1. Zutaten vorbereiten …&#10;2. …" class="input mt-4 resize-y"></textarea>
                @error('instructions') <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p> @enderror
            </section>
        </div>

        <aside class="space-y-6">
            <section class="card overflow-hidden">
                <div class="border-b border-stone-100 px-5 py-4">
                    <h2 class="text-base font-semibold text-stone-900">Rezeptbild</h2>
                    <p class="mt-1 text-xs text-stone-500">JPG, PNG oder WebP · max. 5 MB</p>
                </div>

                <div
                    class="p-5"
                    x-data="{
                        preview: null,
                        dragging: false,
                        pickFile() { $refs.fileInput.click() },
                        setPreview(event) {
                            const file = event.target.files && event.target.files[0];
                            this.preview = file ? URL.createObjectURL(file) : null;
                        }
                    }"
                >
                    <div
                        class="relative flex aspect-[4/3] cursor-pointer items-center justify-center overflow-hidden rounded-2xl border-2 border-dashed border-stone-300 bg-stone-50 transition hover:border-amber-400 hover:bg-amber-50/40"
                        @click="pickFile()"
                        @keydown.enter.prevent="pickFile()"
                        @keydown.space.prevent="pickFile()"
                        role="button"
                        tabindex="0"
                        @dragover.prevent="dragging = true"
                        @dragleave.prevent="dragging = false"
                        @drop.prevent="
                            dragging = false;
                            $refs.fileInput.files = $event.dataTransfer.files;
                            $refs.fileInput.dispatchEvent(new Event('change', { bubbles: true }));
                            $refs.fileInput.dispatchEvent(new Event('input', { bubbles: true }));
                        "
                        :class="dragging ? 'border-amber-400 bg-amber-50/60' : ''"
                    >
                        <template x-if="preview">
                            <img :src="preview" alt="Vorschau des Rezeptbildes" class="absolute inset-0 h-full w-full object-cover">
                        </template>

                        <template x-if="!preview">
                            <div class="absolute inset-0">
                                @if ($existingImage !== null && ! $removeExistingImage)
                                    <img src="{{ Storage::disk('public')->url($existingImage) }}" alt="Aktuelles Rezeptbild" class="absolute inset-0 h-full w-full object-cover">
                                    <div class="absolute inset-0 bg-gradient-to-t from-stone-950/50 to-transparent"></div>
                                    <div class="absolute inset-0 flex items-end justify-end p-3">
                                        <span class="rounded-full bg-white/90 px-3 py-1 text-xs font-semibold text-stone-700">Bild ersetzen</span>
                                    </div>
                                @else
                                    <div class="flex h-full flex-col items-center justify-center px-6 text-center">
                                        <span class="mx-auto flex size-14 items-center justify-center rounded-2xl bg-white text-amber-600 shadow-sm">
                                            <svg class="size-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                                <rect x="3" y="4" width="18" height="16" rx="3" />
                                                <circle cx="8.5" cy="9.5" r="1.75" />
                                                <path d="m21 15-4.5-4.5L7 20" />
                                            </svg>
                                        </span>
                                        <p class="mt-3 text-sm font-medium text-stone-700">Bild hier ablegen oder klicken</p>
                                        <p class="mt-1 text-xs text-stone-500">Ein schönes Foto macht Appetit.</p>
                                    </div>
                                @endif
                            </div>
                        </template>
                    </div>

                    <input
                        x-ref="fileInput"
                        type="file"
                        wire:model="image"
                        accept="image/*"
                        class="sr-only"
                        @change="setPreview($event)"
                    >

                    <div class="mt-3 flex items-center justify-between gap-3">
                        <p class="text-xs text-stone-500" wire:loading wire:target="image">Bild wird hochgeladen …</p>
                        <p class="text-xs text-stone-500" wire:loading.remove wire:target="image">
                            @if ($image !== null)
                                {{ $image->getClientOriginalName() }}
                            @else
                                Noch kein neues Bild ausgewählt.
                            @endif
                        </p>

                        @if (($existingImage !== null && ! $removeExistingImage) || $image !== null)
                            <button type="button" wire:click="removeImage" @click="preview = null" class="text-xs font-semibold text-red-600 hover:text-red-700">
                                Entfernen
                            </button>
                        @endif
                    </div>

                    @error('image') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
                </div>
            </section>

            <section class="card p-5">
                <h2 class="text-base font-semibold text-stone-900">Details</h2>

                <div class="mt-4 space-y-4">
                    <div>
                        <label for="servings" class="label">Portionen</label>
                        <input id="servings" type="number" min="1" max="100" wire:model="servings" placeholder="z. B. 4" class="input">
                        @error('servings') <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="prepTimeMinutes" class="label">Zubereitungszeit (Minuten)</label>
                        <input id="prepTimeMinutes" type="number" min="1" max="1440" wire:model="prepTimeMinutes" placeholder="z. B. 30" class="input">
                        @error('prepTimeMinutes') <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>
                </div>
            </section>

            <div class="sticky bottom-4 space-y-3 rounded-3xl border border-stone-200 bg-white/95 p-4 shadow-lg backdrop-blur">
                <button type="submit" class="btn-primary w-full" wire:loading.attr="disabled" wire:target="save, image">
                    <svg class="size-4" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                        <path fill-rule="evenodd" d="M16.704 4.153a.75.75 0 0 1 .143 1.052l-8 10.5a.75.75 0 0 1-1.127.075l-4.5-4.5a.75.75 0 0 1 1.06-1.06l3.894 3.893 7.48-9.817a.75.75 0 0 1 1.05-.143Z" clip-rule="evenodd" />
                    </svg>
                    <span wire:loading.remove wire:target="save">{{ $recipe !== null ? 'Änderungen speichern' : 'Rezept speichern' }}</span>
                    <span wire:loading wire:target="save">Wird gespeichert …</span>
                </button>
                <a href="{{ $recipe !== null ? route('recipes.show', $recipe) : route('recipes.index') }}" wire:navigate class="btn-secondary w-full">Abbrechen</a>
            </div>
        </aside>
    </form>
</div>
