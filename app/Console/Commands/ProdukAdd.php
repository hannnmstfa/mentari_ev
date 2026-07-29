<?php

namespace App\Console\Commands;

use App\Models\barang_masuk;
use App\Models\product;
use Faker\Factory;
use Illuminate\Console\Command;

class ProdukAdd extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'add:produk {jumlah}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $faker = Factory::create();
        $jumlah = (int) $this->argument('jumlah');

        for ($i = 1; $i <= $jumlah; $i++) {
            $kodeProduk = $faker->randomElement(['SX', 'PL', 'ST', 'TR', 'TC']) . rand(0001, 9999);
            $tgl_input = $faker->dateTimeBetween('-30 days', '+1 weeks');
            $cek = product::where('kode_barang', $kodeProduk)->exists();
            if ($cek) {
                $this->error("Kode $kodeProduk sudah terdaftar...");
            } else {
                $produk = product::forceCreate([
                    'kode_barang' => $kodeProduk,
                    'nama' => $faker->words(2, true),
                    'warna' => $faker->randomElement(['Biru', 'Merah', 'Hitam', 'Putih']),
                    'gambar' => null,
                    'stok' => rand(1, 10),
                    'harga_beli' => rand(4000000, 10000000),
                    'harga_jual' => null,
                    'created_at' => $tgl_input,
                ]);
                barang_masuk::forceCreate([
                    'product_id' => $produk->id,
                    'jumlah' => $produk->stok,
                    'harga_beli' => $produk->harga_beli,
                    'created_at' => $tgl_input,
                    'updated_at' => $tgl_input,
                    'total_bayar' => $produk->stok * $produk->harga_beli,
                ]);
                $this->info('Kode ' . $kodeProduk . ' Berhasil ditambahkan...');
            }
        }
        return Command::SUCCESS;
    }
}
