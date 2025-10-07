<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Category>
 */
class CategoryFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $categories = [
            'Smartphones',
            'Tablets',
            'Teléfonos Básicos',
            'Accesorios',
            'Teléfonos de Lujo',
            'Teléfonos Plegables',
            'Wearables',
            'Cargadores',
            'Fundas y Protectores',
            'Audio'
        ];

        return [
            'name' => fake()->unique()->randomElement($categories),
            'description' => fake()->sentence(10),
            'priority' => fake()->numberBetween(0, 100),
            'estado' => fake()->boolean(80), // 80% de probabilidad de ser true
        ];
    }
}
