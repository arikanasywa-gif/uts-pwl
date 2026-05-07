<?php

namespace Database\Factories;

use App\Models\Clothes;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Clothes>
 */
class ClothesFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $clothes = [
            'Hoodie Oversize',
            'Kaos Polos',
            'Jaket Denim',
            'Kemeja Flannel',
            'Sweater Knit',
            'Celana Cargo',
            'Celana Jeans',
            'Kaos Vintage',
            'Crewneck Basic',
            'Jaket Varsity',
            'Kaos Anime',
            'Kemeja Formal',
        ];

        $sizes = ['S', 'M', 'L', 'XL'];

        return [
            'nama_pakaian' => fake()->randomElement($clothes),
            'ukuran' => fake()->randomElement($sizes),
            'stok' => fake()->numberBetween(0, 100),
            'harga' => fake()->numberBetween(50000, 500000),
        ];
    }
}
