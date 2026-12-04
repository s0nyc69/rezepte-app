<?php

namespace Database\Factories;

use App\Models\Recipe;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Recipe>
 */
class RecipeFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $recipe = fake()->randomElement([
            [
                'title' => 'Cremige Tomaten-Pasta',
                'description' => 'Schnelle Pasta mit samtiger Tomatensoße, Knoblauch und frischem Basilikum.',
                'instructions' => "1. Spaghetti in reichlich Salzwasser al dente kochen.\n2. Knoblauch in Olivenöl glasig dünsten und passierte Tomaten zugeben.\n3. 10 Minuten köcheln lassen und mit Salz, Pfeffer und Zucker abschmecken.\n4. Pasta unterheben, mit Parmesan und Basilikum servieren.",
                'servings' => 2,
                'prep_time_minutes' => 20,
            ],
            [
                'title' => 'Fluffige Pancakes',
                'description' => 'Goldbraune Pancakes, die herrlich locker werden – perfekt fürs Sonntagsfrühstück.',
                'instructions' => "1. Mehl, Backpulver und Zucker vermengen.\n2. Milch und Eier verquirlen und mit den trockenen Zutaten zu einem glatten Teig rühren.\n3. Butter in einer Pfanne schmelzen und portionsweise Pancakes ausbacken.\n4. Mit Ahornsirup und frischem Obst servieren.",
                'servings' => 3,
                'prep_time_minutes' => 15,
            ],
            [
                'title' => 'Ofengemüse mit Feta',
                'description' => 'Buntes Gemüse vom Blech mit würzigem Feta und Rosmarin.',
                'instructions' => "1. Backofen auf 200 °C Umluft vorheizen.\n2. Kartoffeln, Zucchini und Paprika in mundgerechte Stücke schneiden.\n3. Mit Olivenöl, Salz, Pfeffer und Rosmarin mischen und 25 Minuten backen.\n4. Feta zerbröseln, über das Gemüse geben und weitere 10 Minuten backen.",
                'servings' => 4,
                'prep_time_minutes' => 40,
            ],
            [
                'title' => 'Hähnchen-Curry mit Reis',
                'description' => 'Aromatisches Curry mit zartem Hähnchen, Kokosmilch und Limette.',
                'instructions' => "1. Reis nach Packungsanweisung kochen.\n2. Hähnchen in Streifen schneiden und scharf anbraten.\n3. Ingwer und Currypaste kurz mitbraten, Kokosmilch angießen und 15 Minuten köcheln lassen.\n4. Mit Limettensaft abschmecken und mit Reis servieren.",
                'servings' => 4,
                'prep_time_minutes' => 35,
            ],
            [
                'title' => 'Avocado-Toast',
                'description' => 'Knuspriges Brot mit cremiger Avocado, Zitrone und pochiertem Ei.',
                'instructions' => "1. Brot toasten.\n2. Avocado mit Zitronensaft, Salz und Pfeffer zerdrücken.\n3. Ei in simmerndem Wasser pochieren.\n4. Avocadocreme auf dem Toast verteilen, Ei daraufsetzen und mit Chiliflocken bestreuen.",
                'servings' => 1,
                'prep_time_minutes' => 10,
            ],
            [
                'title' => 'Saftiger Schokoladenkuchen',
                'description' => 'Intensiver Schokoladenkuchen mit zartschmelzender Mitte.',
                'instructions' => "1. Backofen auf 180 °C Ober-/Unterhitze vorheizen.\n2. Schokolade und Butter über dem Wasserbad schmelzen.\n3. Eier mit Zucker schaumig schlagen und die Schokoladenmasse unterrühren.\n4. Mehl und Kakao vorsichtig unterheben.\n5. Teig in eine gefettete Form geben und 35–40 Minuten backen.",
                'servings' => 8,
                'prep_time_minutes' => 60,
            ],
        ]);

        return [
            'title' => $recipe['title'],
            'description' => $recipe['description'],
            'instructions' => $recipe['instructions'],
            'servings' => $recipe['servings'],
            'prep_time_minutes' => $recipe['prep_time_minutes'],
            'image_path' => null,
        ];
    }
}
