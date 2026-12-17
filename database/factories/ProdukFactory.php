<?php

namespace Database\Factories;

use App\Models\Kategori;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Produk>
 */
class ProdukFactory extends Factory
{
    public function definition(): array
    {
        return [
            'kategori_id' => Kategori::inRandomOrder()->value('id'),
            'nama_produk' => 'Keripik Pisang ' . fake()->randomElement([
                'Original', 'Coklat', 'Keju', 'Pedas Manis', 'Balado'
            ]),
            'harga' => fake()->numberBetween(10000, 25000),
            'stok' => fake()->numberBetween(0, 50),
            'gambar' => null,
            'deskripsi' => 'Keripik pisang renyah dan lezat.',
        ];
    }
}
