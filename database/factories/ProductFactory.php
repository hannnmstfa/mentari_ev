<?php

namespace Database\Factories;

use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Product>
 */
class ProductFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'kode_barang' => $this->faker->randomElement(['SX', 'PL', 'ST', 'TR', 'TC']) . rand(0001, 9999),
            'nama' => $this->faker->words(2, true),
            'warna' => $this->faker->randomElement(['Biru', 'Merah', 'Hitam', 'Putih']),
            'gambar' => null,
            'stok' => rand(1,10),
            'harga_beli' => rand(4000000, 10000000),
            'harga_jual' => null,
        ];
    }
}
