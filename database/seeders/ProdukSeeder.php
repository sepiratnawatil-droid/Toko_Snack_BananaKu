<?php

namespace Database\Seeders;

use App\Models\Produk;
use App\Models\Kategori;
use Illuminate\Database\Seeder;

class ProdukSeeder extends Seeder
{
    public function run(): void
    {
        $original = Kategori::where('nama_kategori', 'Original')->first();
        $coklat   = Kategori::where('nama_kategori', 'Coklat')->first();
        $keju     = Kategori::where('nama_kategori', 'Keju')->first();
        $pedas    = Kategori::where('nama_kategori', 'Pedas Manis')->first();
        $balado   = Kategori::where('nama_kategori', 'Balado')->first();

        Produk::create([
            'kategori_id' => $original->id,
            'nama_produk' => 'Keripik Pisang Original',
            'harga'       => 15000,
            'stok'        => 50,
            'deskripsi'   => 'Keripik pisang gurih dengan rasa original yang renyah.',
            'gambar'      => null,
        ]);

        Produk::create([
            'kategori_id' => $coklat->id,
            'nama_produk' => 'Keripik Pisang Coklat',
            'harga'       => 18000,
            'stok'        => 40,
            'deskripsi'   => 'Keripik pisang manis berlapis coklat lezat.',
            'gambar'      => null,
        ]);

        Produk::create([
            'kategori_id' => $keju->id,
            'nama_produk' => 'Keripik Pisang Keju',
            'harga'       => 18000,
            'stok'        => 30,
            'deskripsi'   => 'Keripik pisang gurih dengan taburan keju.',
            'gambar'      => null,
        ]);

        Produk::create([
            'kategori_id' => $pedas->id,
            'nama_produk' => 'Keripik Pisang Pedas Manis',
            'harga'       => 17000,
            'stok'        => 25,
            'deskripsi'   => 'Perpaduan rasa pedas dan manis yang nagih.',
            'gambar'      => null,
        ]);

        Produk::create([
            'kategori_id' => $balado->id,
            'nama_produk' => 'Keripik Pisang Balado',
            'harga'       => 17000,
            'stok'        => 20,
            'deskripsi'   => 'Keripik pisang dengan bumbu balado khas.',
            'gambar'      => null,
        ]);
    }
}
