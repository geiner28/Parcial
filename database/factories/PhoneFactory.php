<?php

namespace Database\Factories;

use App\Models\Phone;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Phone>
 */
class PhoneFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = Phone::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        // Marcas populares de teléfonos
        $brands = [
            'Samsung', 'Apple', 'Xiaomi', 'Huawei', 'OnePlus', 
            'Google', 'Motorola', 'Sony', 'LG', 'Nokia'
        ];

        // Modelos por marca (simplificado)
        $models = [
            'Samsung' => ['Galaxy S23', 'Galaxy A54', 'Galaxy Note 20', 'Galaxy Z Fold 4'],
            'Apple' => ['iPhone 14', 'iPhone 13', 'iPhone SE', 'iPhone 12'],
            'Xiaomi' => ['Redmi Note 12', 'Mi 13', 'Poco X5', 'Redmi 10'],
            'Huawei' => ['P50 Pro', 'Mate 40', 'Nova 10', 'Y6 Prime'],
            'OnePlus' => ['Nord 2T', '10 Pro', '9RT', 'Nord CE 2'],
            'Google' => ['Pixel 7', 'Pixel 6a', 'Pixel 7 Pro', 'Pixel 6'],
            'Motorola' => ['Edge 30', 'Moto G82', 'Edge 20', 'Moto G72'],
            'Sony' => ['Xperia 1 IV', 'Xperia 5 IV', 'Xperia 10 IV', 'Xperia Pro-I'],
            'LG' => ['Wing', 'V60 ThinQ', 'K92', 'Stylo 6'],
            'Nokia' => ['X30', 'G60', 'C31', 'XR21']
        ];

        $selectedBrand = $this->faker->randomElement($brands);
        $selectedModel = $this->faker->randomElement($models[$selectedBrand]);

        return [
            'category_id' => \App\Models\Category::inRandomOrder()->first()?->id ?? \App\Models\Category::factory(),
            'phone_brand' => $selectedBrand,
            'phone_model' => $selectedModel,
            'barcode' => strtoupper($this->faker->unique()->bothify('??########')), // Ej: AB12345678
            'phone_price' => $this->faker->randomFloat(2, 100, 2500), // Entre $100 y $2500
            'phone_display_size' => $this->faker->randomElement([4, 5, 6, 7, 8, null]), // Tamaños comunes en pulgadas
            'phone_is_smartphone' => $this->faker->boolean(85), // 85% probabilidad de ser smartphone
        ];
    }

    /**
     * Indicate that the phone is a smartphone.
     *
     * @return static
     */
    public function smartphone()
    {
        return $this->state(function (array $attributes) {
            return [
                'phone_is_smartphone' => true,
                'phone_display_size' => $this->faker->randomElement([5, 6, 7]), // Smartphones suelen tener pantallas más grandes
            ];
        });
    }

    /**
     * Indicate that the phone is not a smartphone.
     *
     * @return static
     */
    public function basicPhone()
    {
        return $this->state(function (array $attributes) {
            return [
                'phone_is_smartphone' => false,
                'phone_display_size' => $this->faker->randomElement([2, 3, 4, null]), // Teléfonos básicos tienen pantallas más pequeñas
                'phone_price' => $this->faker->randomFloat(2, 20, 200), // Precios más bajos para teléfonos básicos
            ];
        });
    }

    /**
     * Indicate that the phone is premium.
     *
     * @return static
     */
    public function premium()
    {
        return $this->state(function (array $attributes) {
            return [
                'phone_price' => $this->faker->randomFloat(2, 800, 2500),
                'phone_is_smartphone' => true,
                'phone_display_size' => $this->faker->randomElement([6, 7, 8]),
            ];
        });
    }
}
