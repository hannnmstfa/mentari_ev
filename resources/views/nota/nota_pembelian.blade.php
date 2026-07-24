<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nota Pembelian</title>
    <style>
    @page {
        size: 21cm 33cm;
        /* Setengah F4 */
        margin: 0.8cm;
        /* Margin diperkecil */
    }

    body {
        font-family: Arial, sans-serif;
        margin: 0;
        padding: 0;
        size: 21cm 16.5cm;
    }

    .container {
        /* display: grid;
        grid-template-columns: 1fr 1fr !important; */
        /* Membagi container menjadi dua kolom */
        /* gap: 0px; */
        /* Jarak antara kolom */
        align-items: start;
        /* Menyelaraskan elemen secara vertikal di bagian atas */
        /* margin-bottom: 10px; */
    }

    .logo {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        /* border: 1px solid black; */
        /* padding: 10px; */
    }

    .logo p {
        text-align: left;
        margin: 2px 0;
    }

    .logo img {
        /* width: 150px; */
        height: auto;
    }

    .info {
        display: flex;
        flex-direction: column;
        /* border: 1px solid black; */
        padding: 10px;
    }

    .info p {
        margin: 2px 0;
    }

    .tabel-info td,
    .tabel-info {
        padding: 3px 0px;
    }

    .tabel-info td {
        border: 0px solid black;
        text-align: left;
    }

    .tabel-info td:nth-child(1) {
        width: 35%;
        padding: 0px;
    }

    .tabel-info td:nth-child(2) {
        /* width: 25px; */
        width: 2%;
        padding: 0px;
    }

    .header {
        text-align: center;
        font-size: 15px;
        font-weight: bold;
        margin-bottom: 5px;
    }

    .table {
        width: 100%;
        border-collapse: collapse;
        /* margin-top: 10px; */
    }

    .table thead th {
        border: 1px solid #303030;
        padding: 2px;
        font-size: 12px;
        text-align: center;
    }

    .table thead tr {
        border: 1px solid black;

    }

    tbody tr td {
        border: 1px solid black;
        height: 10px;
        text-align: right;
        font-size: 12px;
        padding: 2px 2px;
    }

    .total {
        margin-top: 10px;
        text-align: right;
        font-weight: bold;
    }
    </style>
</head>

<body>
    <!-- Container Utama -->
    <div class="container">
        <table style="width: 100%; border-collapse:collapse; border:0px;">
            <tr>
                <!-- Kolom Pertama: Logo -->
                <td
                    style="width: 30%;  text-align:left; vertical-align: top;border:0px;  padding: 0px; border-collapse:collapse">
                    <div class="logo">
                        <img src="{{public_path('./image/logo.jpg')}}" alt="Logo" style="width: 200px; height: auto;">
                        <div style="text-align: center;">
                            <p>JL.KUDUS-PURWODADI KALIREJO,</p>
                            <p>UNDAAN,KUDUS HP, 089699906669</p>
                            <p>IG:RajaEV Tiktok:Raja Ev FB:Raja Ev</p>
                        </div>
                    </div>
                </td>

                <!-- Kolom Kedua: Informasi Pembeli -->
                <td
                    style="width: 35%;  text-align:left;vertical-align: top;border:0px solid black;  padding: 0px;border-collapse:collapse">
                    <div class="info">
                        <table style="border-collapse:collapse; border:0px;">
                            <tr class="tabel-info" style="border:0px;">
                                <td>No Pembelian</td>
                                <td>:&nbsp;</td>
                                <td>{{ $pembeli->no_pembelian }}</td>
                            </tr>
                            <tr class="tabel-info">
                                <td>Tanggal</td>
                                <td>:&nbsp;</td>
                                <td>
                                    {{ \Carbon\Carbon::parse($pembeli->updated_att)->isoFormat('dddd, DD MMMM YYYY') }}
                                </td>
                            </tr>
                            <tr class="tabel-info">
                                <td>Nama Pembeli</td>
                                <td>:&nbsp;</td>
                                <td>
                                    {{ $pembeli->nama_pembeli }}
                                </td>
                            </tr>
                            <tr class="tabel-info">
                                <td>No HP</td>
                                <td>:&nbsp;</td>
                                <td>
                                    {{ $pembeli->noHP }}
                                </td>
                            </tr>
                            <tr class="tabel-info">
                                <td>Alamat</td>
                                <td>:&nbsp; </td>
                                <td>{{ $pembeli->alamat }}
                                </td>
                            </tr>

                        </table>
                    </div>
                </td>
                <td
                    style="width: 30%;  text-align:left;vertical-align: top;border:0px;  padding: 0px;border-collapse:collapse">
                    <div class="info">
                        <table>
                            <tr class="tabel-info">
                                <td>Syarat Pembayaran</td>
                                <td>:&nbsp;</td>
                                <td>{{ $metodePembayaran }}</td>
                            </tr>
                            <tr class="tabel-info">
                                <td>Tanggal Kirim</td>
                                <td>:&nbsp;</td>
                                <td>{{ $pembeli->tanggal_kirim }}</td>
                            </tr>
                            <tr class="tabel-info">
                                <td>FOB</td>
                                <td>:</td>
                                <td></td>
                            </tr>
                            <tr class="tabel-info">
                                <td>Ekspedisi</td>
                                <td>:</td>
                                <td></td>
                            </tr>
                            <tr class="tabel-info">
                                <td>PO NO</td>
                                <td>:</td>
                                <td></td>
                            </tr>
                            <tr class="tabel-info">
                                <td>Mata Uang</td>
                                <td>:</td>
                                <td></td>
                            </tr>

                        </table>
                    </div>
                </td>
            </tr>
        </table>
    </div>
    <!-- Header Nota -->
    <div class="header">NOTA PEMBELIAN</div>

    <!-- Tabel Transaksi -->
    <table class="table">
        <thead style="background-color: black;color:white;">
            <tr>
                <th>Produk</th>
                <th>Harga PerBarang</th>
                <th>Jumlah</th>
                <th>SubHarga Barang</th>
                <th>Diskon </th>
                <th>Total Harga</th>
                <th>Keterangan</th>
            </tr>
        </thead>
        <tbody>
            @php
            // Ambil total data yang ada
            $totalData = count($transaksi);
            // Tentukan jumlah baris yang akan ditampilkan (maksimal 10 atau sesuai data)
            $maxRows = max(11, $totalData);
            @endphp

            @for($i = 0; $i < $maxRows; $i++) <tr>
                @if(isset($transaksi[$i]))
                <td style="text-align:left; width:30%; text-transform:capitalize;">
                    &nbsp; {{ $transaksi[$i]->product->nama ?? 'Produk Tidak Ditemukan' }}
                </td>
                <td style="">Rp {{number_format( $transaksi[$i]->product->harga_jual, 0, ',', '.') }}</td>
                <td style="width: 1px;text-align:center;">{{ $transaksi[$i]->jumlah }}</td>
                <td>
                    @if($transaksi[$i]->jumlah && $transaksi[$i]->product->harga_jual)
                    Rp
                    {{ number_format($transaksi[$i]->jumlah * $transaksi[$i]->product->harga_jual, 0, ',', '.') }}
                    @endif
                </td>
                <td style="">Rp {{ number_format($transaksi[$i]->diskon, 0, ',', '.') }}</td>
                <td>Rp {{ number_format($transaksi[$i]->subtotal, 0, ',', '.') }}</td>
                <td></td>
                @else
                {{-- Tampilkan baris kosong jika tidak ada data --}}
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                @endif
                </tr>
                @endfor
                <tr>
                    <td colspan="5"><b>Total Bayar</b></td>
                    <td> Rp {{ number_format($pembeli->total_dibayar, 0, ',', '.') }}</td>
                    <td></td>

                </tr>
        </tbody>
    </table>


    <table style="width:100%; border-collapse:collapse; border:0px solid black;">
        <tr>
            <td
                style="width:60%;text-align:left; vertical-align:top;border:0px solid black;text-wrap:wrap;padding: 0px; border-collapse:collapse">
                 <p>Catatan:</p>
                <ol style="text-wrap: wrap;">
                   <li>
                        Ketika mencapai pengecasan 100% bisa charger 2X. Maximal per 4 jam, jeda 10-15 menit.
                    </li>
                    <li>Pengecasan yg baik ketika baterai sisa minimal 2 bar charge sampai hijau.</li>
                    <li>Tidak disarankan untuk meng-charger langsung setelah pemakaian listrik, dianjurkan untuk mendinginkan baterai minimal 20 menit terlebih dahulu.</li>
                </ol>
            </td>

            <td
                style="width:30%;text-align:center; vertical-align: top;border:0px;  padding: 0px; border-collapse:collapse">
                <p>
                    Tanda tangan
                </p>
            </td>
        </tr>
    </table>
    <p style="width:80%">
        <b style="font-size:12px;;margin-top:200px; ">*Itu cara agar baterai jenis lead acid menjadi awet.
            Berbeda dengan lithium.
            Jadi
            next
            lebih hati-hati sebab bisa
            melewati garansi</b>
    </p>
</body>

</html>