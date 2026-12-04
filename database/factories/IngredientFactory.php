<?php

namespace Database\Factories;

use App\Models\Ingredient;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Ingredient>
 */
class IngredientFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->unique()->randomElement([
                'Mehl',
                'Milch',
                'Butter',
                'Zucker',
                'Eier',
                'Salz',
                'Pfeffer',
                'Olivenöl',
                'Knoblauch',
                'Zwiebeln',
                'Tomaten',
                'Passierte Tomaten',
                'Basilikum',
                'Parmesan',
                'Spaghetti',
                'Kartoffeln',
                'Zucchini',
                'Paprika',
                'Feta',
                'Rosmarin',
                'Hähnchenbrust',
                'Kokosmilch',
                'Currypaste',
                'Basmatireis',
                'Ingwer',
                'Limette',
                'Avocado',
                'Vollkornbrot',
                'Zitrone',
                'Chiliflocken',
                'Zartbitterschokolade',
                'Backkakao',
                'Backpulver',
                'Vanillezucker',
            ]),
        ];
    }
}
