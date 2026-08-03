<?php

namespace App\Console\Commands;

use App\Models\barang_masuk;
use App\Models\barang_masuk_sparepart;
use App\Models\customer_service;
use App\Models\Pemasukan;
use App\Models\pemasukan_service;
use App\Models\pembeli;
use App\Models\pengeluaran;
use App\Models\product;
use App\Models\sparepart;
use App\Models\SparepartService;
use App\Models\tagihan;
use App\Models\transaksi_jual;
use App\Models\transaksi_service;
use App\Models\TransaksiJualItem;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class MigrasiServer extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'migrasi:server {tabel}';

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
        $db_old = DB::connection('mysql_old');
        $tabel = $this->argument('tabel') ?? null;
        switch ($tabel) {
            case 'produk':
                $this->info('Menyiapkan informasi produk');
                $this->info('=======================================');
                $produks = $db_old->table('product')->get();
                sleep(2);
                $this->info('Memulai migrasi produk ke database baru');
                sleep(2);
                foreach ($produks as $produk) {
                    product::forceCreate([
                        'id' => $produk->id,
                        'kode_barang' => $produk->kode_barang,
                        'nama' => $produk->nama,
                        'warna' => $produk->warna,
                        'gambar' => $produk->gambar,
                        'stok' => $produk->stok,
                        'harga_beli' => $produk->harga_beli,
                        'harga_jual' => $produk->harga_jual,
                        'created_at' => $produk->created_at,
                        'updated_at' => $produk->updated_at,
                    ]);
                    $this->info('Produk ' . $produk->nama . ' Berhasil di migrasi.');
                }
                $this->info('Berhasil memindahkan ' . $produks->count() . ' data stok produk.');
                sleep(2);
                $barang_masuk = $db_old->table('barang_masuk')->get();
                sleep(2);
                $this->info('Memulai migrasi Barang masuk ke database baru');
                $this->info('=======================================');
                foreach ($barang_masuk as $barang) {
                    barang_masuk::forceCreate([
                        'id' => $barang->id,
                        'product_id' => $barang->product_id,
                        'jumlah' => $barang->jumlah,
                        'harga_beli' => $barang->harga_beli,
                        'total_bayar' => $barang->total_bayar,
                        'created_at' => $barang->created_at,
                        'updated_at' => $barang->updated_at,
                    ]);
                }
                $this->info('=======================================');
                $this->info('Berhasil memindahkan ' . $barang_masuk->count() . ' data produk masuk.');
                return COMMAND::SUCCESS;

            case 'sparepart':
                $this->info('Menyiapkan informasi sparepart');
                $this->info('=======================================');
                $spareparts = $db_old->table('sparepart')->get();
                sleep(2);
                $this->info('Memulai migrasi sparepart ke database baru');
                sleep(2);
                foreach ($spareparts as $sparepart) {
                    sparepart::forceCreate([
                        'id' => $sparepart->id,
                        'kode_sparepart' => $sparepart->kode_sparepart,
                        'nama_sparepart' => $sparepart->nama_sparepart,
                        'gambar_sparepart' => $sparepart->gambar_sparepart,
                        'stok_sparepart' => $sparepart->stok_sparepart,
                        'harga_beli_sparepart' => $sparepart->harga_beli_sparepart,
                        'harga_jual_sparepart' => $sparepart->harga_jual_sparepart,
                        'created_at' => $sparepart->created_at,
                        'updated_at' => $sparepart->updated_at,
                    ]);
                    $this->info('Sparepart ' . $sparepart->nama_sparepart . ' Berhasil di migrasi.');
                }
                $this->info('Berhasil memindahkan ' . $spareparts->count() . ' data stok sparepart.');
                $this->info('=======================================');
                sleep(2);
                $barang_masuk_sparepart = $db_old->table('barang_masuk_sparepart')->get();
                sleep(2);
                $this->info('Memulai migrasi Sparepart masuk ke database baru');
                $this->info('=======================================');
                foreach ($barang_masuk_sparepart as $sparepartMasuk) {
                    barang_masuk_sparepart::forceCreate([
                        'id' => $sparepartMasuk->id,
                        'sparepart_id' => $sparepartMasuk->sparepart_id,
                        'jumlah' => $sparepartMasuk->jumlah,
                        'harga_beli' => $sparepartMasuk->harga_beli,
                        'total_bayar' => $sparepartMasuk->total_bayar,
                        'created_at' => $sparepartMasuk->created_at,
                        'updated_at' => $sparepartMasuk->updated_at,
                    ]);
                }
                $this->info('=======================================');
                $this->info('Berhasil memindahkan ' . $barang_masuk_sparepart->count() . ' data sparepart masuk.');
                return COMMAND::SUCCESS;

            case 'transaksi_sepeda':
                $this->info('Menyiapkan Informasi Transaksi Sepeda');
                $this->info('===============================================================');
                $pembelis = $db_old->table('pembeli')->get();
                sleep(2);
                $this->info('Memindahkan data pembeli');
                $this->info('===============================================================');
                sleep(1);
                $gagal = 0;
                $sukses = 0;
                foreach ($pembelis as $pembeli) {
                    pembeli::forceCreate([
                        'id' => $pembeli->id,
                        'no_pembelian' => $pembeli->no_pembelian,
                        'nama_pembeli' => $pembeli->nama_pembeli,
                        'alamat' => $pembeli->alamat,
                        'noHP' => $pembeli->noHP,
                        'total_dibayar' => $pembeli->total_dibayar,
                        'tanggal_kirim' => $pembeli->tanggal_kirim,
                        'created_at' => $pembeli->created_at,
                        'updated_at' => $pembeli->updated_at,
                        'deleted_at' => $pembeli->deleted_at,
                    ]);
                    $transaksis = $db_old->table('transaksi_jual')->where('pembeli_id', $pembeli->id)->get();
                    if ($transaksis->count() > 0) {
                        $trxFirst = $transaksis->first();
                        $totalHarga = 0;
                        $trxNew = transaksi_jual::forceCreate([
                            'pembeli_id' => $pembeli->id,
                            'total_harga' => $totalHarga,
                            'metode_pembayaran' => $trxFirst->metode_pembayaran,
                            'status' => $trxFirst->status,
                            'created_at' => $trxFirst->created_at,
                            'updated_at' => $trxFirst->updated_at,
                            'deleted_at' => $trxFirst->deleted_at,
                        ]);
                        foreach ($transaksis as $transaksi) {
                            TransaksiJualItem::forceCreate([
                                'transaksi_jual_id' => $trxNew->id,
                                'product_id' => $transaksi->product_id,
                                'jumlah' => $transaksi->jumlah,
                                'harga' => ($transaksi->subtotal + $transaksi->diskon) / $transaksi->jumlah,
                                'diskon' => $transaksi->diskon,
                                'subtotal' => $transaksi->subtotal,
                            ]);
                            $totalHarga += $transaksi->subtotal;
                        }
                        $trxNew->forceFill([
                            'total_harga' => $totalHarga,
                        ]);
                        $trxNew->save();
                        Pemasukan::forceCreate([
                            'transaksi_jual_id' => $trxNew->id,
                            'jumlah' => $totalHarga,
                            'created_at' => $trxNew->created_at,
                            'updated_at' => $trxNew->updated_at,
                            'deleted_at' => $trxNew->deleted_at,
                        ]);
                        $this->info('Berhasil menambahkan transaksi ' . $pembeli->no_pembelian);
                        $sukses++;
                    } else {
                        $this->error('Transaksi dengan Nomor ' . $pembeli->no_pembelian . ' tidak ditemukan...');
                        $gagal++;
                    }
                }
                $this->info('===============================================================');
                $this->info('Berhasil memindahkan ' . $sukses . ' Transaksi pembeli ke server baru');
                $this->error($gagal . ' Transaksi tidak ditemukan');
                $this->info('===============================================================');
                return COMMAND::SUCCESS;

            case 'transaksi_sparepart':
                $this->info('Menyiapkan Informasi Transaksi Sparepart');
                $this->info('===============================================================');
                $customers = $db_old->table('customer_service')->get();
                sleep(2);
                $this->info('Memindahkan data customer');
                $this->info('===============================================================');
                sleep(1);
                $gagal = 0;
                $sukses = 0;
                foreach ($customers as $customer) {
                    customer_service::forceCreate([
                        'id' => $customer->id,
                        'no_service' => $customer->no_service,
                        'nama_customer' => $customer->nama_customer,
                        'alamat' => $customer->alamat,
                        'noHP' => $customer->noHP,
                        'keterangan' => $customer->keterangan,
                        'total_dibayar' => $customer->total_dibayar,
                        'created_at' => $customer->created_at,
                        'updated_at' => $customer->updated_at,
                        'deleted_at' => $customer->deleted_at,
                    ]);
                    $services = $db_old->table('transaksi_service')->where('customer_service_id', $customer->id)->get();
                    if ($services->count() > 0) {
                        $serviceFirst = $services->first();
                        $totalHarga = 0;
                        $trxService = transaksi_service::forceCreate([
                            'customer_service_id' => $customer->id,
                            'total_harga' => $totalHarga,
                            'biaya_service' => $serviceFirst->biaya_service,
                            'metode_pembayaran' => $serviceFirst->metode_pembayaran,
                            'is_sparepart' => true,
                            'created_at' => $serviceFirst->created_at,
                            'updated_at' => $serviceFirst->updated_at,
                            'deleted_at' => $serviceFirst->deleted_at,
                        ]);
                        foreach ($services as $service) {
                            SparepartService::forceCreate([
                                'transaksi_service_id' => $trxService->id,
                                'sparepart_id' => $service->sparepart_id,
                                'jumlah' => $service->jumlah,
                                'harga_jual_sparepart' => ($service->subtotal + $service->diskon) / $service->jumlah,
                                'diskon' => $service->diskon,
                                'subtotal' => $service->subtotal,
                                'created_at' => $serviceFirst->created_at,
                                'updated_at' => $serviceFirst->updated_at,
                            ]);
                            $totalHarga += $service->subtotal;
                        }
                        $trxService->forceFill([
                            'total_harga' => $totalHarga,
                        ]);
                        $trxService->save();
                        pemasukan_service::forceCreate([
                            'customer_service_id' => $customer->id,
                            'transaksi_service_id' => $trxService->id,
                            'created_at' => $serviceFirst->created_at,
                            'updated_at' => $serviceFirst->updated_at,
                            'deleted_at' => $serviceFirst->deleted_at,
                        ]);
                        $this->info('Berhasil menambahkan service ' . $customer->no_service);
                        $sukses++;
                    } elseif ($db_old->table('pemasukan_service')->where('customer_service_id', $customer->id)->exists()) {
                        $cek_pemasukan = $db_old->table('pemasukan_service')->where('customer_service_id', $customer->id)->get();
                        if ($cek_pemasukan->count() > 0) {
                            foreach ($cek_pemasukan as $pemasukan) {
                                $trxService = transaksi_service::forceCreate([
                                    'customer_service_id' => $customer->id,
                                    'total_harga' => $customer->total_dibayar,
                                    'biaya_service' => $customer->total_dibayar,
                                    'metode_pembayaran' => 'CASH',
                                    'is_sparepart' => false,
                                    'created_at' => $customer->created_at,
                                    'updated_at' => $customer->updated_at,
                                    'deleted_at' => $customer->deleted_at,
                                ]);
                                pemasukan_service::forceCreate([
                                    'customer_service_id' => $customer->id,
                                    'transaksi_service_id' => $trxService->id,
                                    'created_at' => $customer->created_at,
                                    'updated_at' => $customer->updated_at,
                                    'deleted_at' => $customer->deleted_at,
                                ]);
                                $this->info('Berhasil menambahkan service ' . $customer->no_service);
                                $sukses++;
                            }
                        }
                    } else {
                        $this->error('Gagal mendapatkan informasi service ' . $customer->no_service);
                        $gagal++;
                    }
                }
                $this->info('===============================================================');
                $this->info('Berhasil memindahkan ' . $sukses . ' dari ' . $customers->count() . ' data customer Service ke server baru');
                $this->error($gagal . ' data gagal dipindahkan');
                $this->info('===============================================================');
                return COMMAND::SUCCESS;

            case 'pengeluaran':
                $this->info('Menyiapkan Informasi Transaksi Pengeluaran');
                $this->info('===============================================================');
                $pengeluarans = $db_old->table('pengeluaran')->get();
                sleep(2);
                $this->info('Memindahkan data pengeluaran');
                $this->info('===============================================================');
                sleep(1);
                foreach ($pengeluarans as $pengeluaran) {
                    pengeluaran::forceCreate([
                        'deskripsi_pengeluaran' => $pengeluaran->deskripsi_pengeluaran,
                        'jumlah' => $pengeluaran->jumlah,
                        'nominal' => $pengeluaran->nominal,
                        'total' => $pengeluaran->total,
                        'created_at' => $pengeluaran->created_at,
                        'updated_at' => $pengeluaran->updated_at,
                        'deleted_at' => $pengeluaran->deleted_at,
                    ]);
                    $this->info('Berhasil menyimpan data pengeluaran: ' . $pengeluaran->deskripsi_pengeluaran);
                }
                return COMMAND::SUCCESS;

            default:
                $this->error('Tidak ditemukan migrasi untuk tabel ' . $tabel . ' !!!');
                return COMMAND::INVALID;
        }
    }
}
