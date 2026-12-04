<?php

namespace Database\Seeders;

use App\Models\Ingredient;
use App\Models\Recipe;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        User::firstOrCreate(
            ['email' => 'test@example.com'],
            [
                'name' => 'Test User',
                'password' => 'password',
            ],
        );

        $this->seedRecipes();
    }

    /**
     * Seed a small collection of demo recipes with their ingredients.
     */
    private function seedRecipes(): void
    {
        $recipes = [
            [
                'title' => 'Cremige Tomaten-Pasta',
                'description' => 'Schnelle Pasta mit samtiger Tomatensoße, Knoblauch und frischem Basilikum.',
                'instructions' => "1. Spaghetti in reichlich Salzwasser al dente kochen.\n2. Knoblauch in Olivenöl glasig dünsten und passierte Tomaten zugeben.\n3. 10 Minuten köcheln lassen und mit Salz, Pfeffer und Zucker abschmecken.\n4. Pasta unterheben, mit Parmesan und Basilikum servieren.",
                'servings' => 2,
                'prep_time_minutes' => 20,
                'ingredients' => [
                    ['Spaghetti', 250, 'g'],
                    ['Passierte Tomaten', 400, 'g'],
                    ['Knoblauch', 2, 'Zehen'],
                    ['Olivenöl', 2, 'EL'],
                    ['Basilikum', 1, 'Bund'],
                    ['Parmesan', 40, 'g'],
                ],
            ],
            [
                'title' => 'Fluffige Pancakes',
                'description' => 'Goldbraune Pancakes, die herrlich locker werden – perfekt fürs Sonntagsfrühstück.',
                'instructions' => "1. Mehl, Backpulver und Zucker vermengen.\n2. Milch und Eier verquirlen und mit den trockenen Zutaten zu einem glatten Teig rühren.\n3. Butter in einer Pfanne schmelzen und portionsweise Pancakes ausbacken.\n4. Mit Ahornsirup und frischem Obst servieren.",
                'servings' => 3,
                'prep_time_minutes' => 15,
                'ingredients' => [
                    ['Mehl', 200, 'g'],
                    ['Milch', 250, 'ml'],
                    ['Eier', 2, 'Stück'],
                    ['Backpulver', 1, 'TL'],
                    ['Zucker', 2, 'EL'],
                    ['Butter', 30, 'g'],
                ],
            ],
            [
                'title' => 'Ofengemüse mit Feta',
                'description' => 'Buntes Gemüse vom Blech mit würzigem Feta und Rosmarin.',
                'instructions' => "1. Backofen auf 200 °C Umluft vorheizen.\n2. Kartoffeln, Zucchini und Paprika in mundgerechte Stücke schneiden.\n3. Mit Olivenöl, Salz, Pfeffer und Rosmarin mischen und 25 Minuten backen.\n4. Feta zerbröseln, über das Gemüse geben und weitere 10 Minuten backen.",
                'servings' => 4,
                'prep_time_minutes' => 40,
                'ingredients' => [
                    ['Kartoffeln', 600, 'g'],
                    ['Zucchini', 2, 'Stück'],
                    ['Paprika', 2, 'Stück'],
                    ['Feta', 200, 'g'],
                    ['Olivenöl', 4, 'EL'],
                    ['Rosmarin', 2, 'Zweige'],
                ],
            ],
            [
                'title' => 'Hähnchen-Curry mit Reis',
                'description' => 'Aromatisches Curry mit zartem Hähnchen, Kokosmilch und Limette.',
                'instructions' => "1. Reis nach Packungsanweisung kochen.\n2. Hähnchen in Streifen schneiden und scharf anbraten.\n3. Ingwer und Currypaste kurz mitbraten, Kokosmilch angießen und 15 Minuten köcheln lassen.\n4. Mit Limettensaft abschmecken und mit Reis servieren.",
                'servings' => 4,
                'prep_time_minutes' => 35,
                'ingredients' => [
                    ['Hähnchenbrust', 500, 'g'],
                    ['Kokosmilch', 400, 'ml'],
                    ['Currypaste', 2, 'EL'],
                    ['Basmatireis', 300, 'g'],
                    ['Ingwer', 20, 'g'],
                    ['Limette', 1, 'Stück'],
                ],
            ],
            [
                'title' => 'Avocado-Toast',
                'description' => 'Knuspriges Brot mit cremiger Avocado, Zitrone und pochiertem Ei.',
                'instructions' => "1. Brot toasten.\n2. Avocado mit Zitronensaft, Salz und Pfeffer zerdrücken.\n3. Ei in simmerndem Wasser pochieren.\n4. Avocadocreme auf dem Toast verteilen, Ei daraufsetzen und mit Chiliflocken bestreuen.",
                'servings' => 1,
                'prep_time_minutes' => 10,
                'ingredients' => [
                    ['Avocado', 1, 'Stück'],
                    ['Vollkornbrot', 2, 'Scheiben'],
                    ['Zitrone', 0.5, 'Stück'],
                    ['Chiliflocken', 1, 'Prise'],
                    ['Eier', 1, 'Stück'],
                ],
            ],
            [
                'title' => 'Saftiger Schokoladenkuchen',
                'description' => 'Intensiver Schokoladenkuchen mit zartschmelzender Mitte.',
                'instructions' => "1. Backofen auf 180 °C Ober-/Unterhitze vorheizen.\n2. Schokolade und Butter über dem Wasserbad schmelzen.\n3. Eier mit Zucker schaumig schlagen und die Schokoladenmasse unterrühren.\n4. Mehl und Kakao vorsichtig unterheben.\n5. Teig in eine gefettete Form geben und 35–40 Minuten backen.",
                'servings' => 8,
                'prep_time_minutes' => 60,
                'ingredients' => [
                    ['Zartbitterschokolade', 200, 'g'],
                    ['Butter', 200, 'g'],
                    ['Zucker', 180, 'g'],
                    ['Eier', 4, 'Stück'],
                    ['Mehl', 120, 'g'],
                    ['Backkakao', 30, 'g'],
                ],
            ],
        ];

        foreach ($recipes as $recipeData) {
            $recipe = Recipe::updateOrCreate(
                ['title' => $recipeData['title']],
                [
                    'description' => $recipeData['description'],
                    'instructions' => $recipeData['instructions'],
                    'servings' => $recipeData['servings'],
                    'prep_time_minutes' => $recipeData['prep_time_minutes'],
                ],
            );

            $ingredients = [];

            foreach ($recipeData['ingredients'] as [$name, $amount, $unit]) {
                $ingredient = Ingredient::firstOrCreate(['name' => $name]);

                $ingredients[$ingredient->id] = [
                    'amount' => $amount,
                    'unit' => $unit,
                ];
            }

            $recipe->ingredients()->sync($ingredients);
        }
    }
}
