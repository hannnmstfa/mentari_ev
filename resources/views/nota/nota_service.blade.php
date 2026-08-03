<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nota Service</title>
    <style>
        @page {
            size: 21cm 33cm;
            /* Setengah F4 */
            margin: 1cm;
        }

        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
        }

        .logo {
            display: flex;
            flex-direction: column;
            align-items: center;
            /* text-align: center; */
            justify-content: center;

            /* border: 1px solid black; */
            /* padding: 10px; */
        }

        .logo p {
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
            padding: 10px 2px;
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
    </style>
</head>

<body>
    <div class="container">
        <table style="width: 100%; border-collapse:collapse; border:0px;">
            <tr>
                <!-- Kolom Pertama: Logo -->
                <td
                    style="width: 30%;  text-align:center; vertical-align: top;border:1px;  padding: 0px; border-collapse:collapse">
                    <div class="logo">
                        <img src="{{public_path('/assets/logo.jpeg')}}" alt="Logo" style="width: 150px; height: 120px;">
                        <div style="text-align: center;">
                            <p style="text-align: center;">JL KUDUS PURWODADI UNDAAN LOR</p>
                            <p style="text-align: center;">UNDAAN, KUDUS - HP: 081541414188</p>
                            <!-- <p style="text-align: center;">IG:RajaEV Tiktok:Raja Ev FB:Raja Ev</p> -->
                        </div>
                    </div>
                </td>

                <!-- Kolom Kedua: Informasi Pembeli -->
                <td
                    style="width: 35%;  text-align:left;vertical-align: top;border:0px;  padding: 0px;border-collapse:collapse">
                    <div class="info">
                        <table style="border-collapse:collapse; border:0px;">
                            <tr class="tabel-info" style="border:0px;">
                                <td>No Service</td>
                                <td>:&nbsp;</td>
                                <td>{{ $customer_service->no_service }}
                                </td>
                            </tr>
                            <tr class="tabel-info">
                                <td>Tanggal</td>
                                <td>:&nbsp;</td>
                                <td>{{ \Carbon\Carbon::parse($customer_service->updated_at)->isoFormat('dddd, DD MMMM YYYY') }}
                                </td>
                            </tr>
                            <tr class="tabel-info">
                                <td>Nama</td>
                                <td>:&nbsp;</td>
                                <td>{{ $customer_service->nama_customer }}
                                </td>
                            </tr>
                            <tr class="tabel-info">
                                <td>No HP</td>
                                <td>:&nbsp;</td>
                                <td>{{ $customer_service->noHP }}
                                </td>
                            </tr>
                            <tr class="tabel-info">
                                <td>Alamat</td>
                                <td>:&nbsp;</td>
                                <td>{{ $customer_service->alamat }}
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
                                <td>:</td>
                                <td></td>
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


    <!-- Tabel service -->
    <h1 class="header" style="text-align: center;">NOTA SERVICE</h1>
    <table class="table">
        <thead style="background-color: black;color:white;">
            <tr>
                <th>Sparepart</th>
                <th style="width: 1px;text-align:center;">Jumlah</th>
                <th>Harga</th>
                <th>Diskon </th>
                <th>Subtotal</th>
                <th>Keterangan</th>

            </tr>
        </thead>
        <tbody>
            @php
                // Kumpulkan semua baris yang akan ditampilkan
                $rows = [];
                foreach ($pemasukan_services as $pemasukan) {
                    if ($pemasukan->transaksi_service) {
                        if ($pemasukan->transaksi_service->biaya_service !== 0) {
                            $rows[] = ['type' => 'service', 'data' => $pemasukan];
                        }
                        $rows[] = ['type' => 'sparepart', 'data' => $pemasukan];
                    } else {
                        $rows[] = ['type' => 'customer_service', 'data' => $pemasukan];
                    }
                }

                $totalData = count($rows);
                $maxRows = max(11, $totalData);
            @endphp

            @for($i = 0; $i < $maxRows; $i++)
                <tr>
                    @if(isset($rows[$i]))
                        @php $item = $rows[$i]; @endphp

                        @if($item['type'] === 'service')
                            <!-- Baris Service -->
                            <td style="text-align:left; width:30%;text-transform:capitalize;">
                                &nbsp;{{ $item['data']->customer_service->keterangan }}
                            </td>
                            <td style="text-align: center;">1</td>
                            <td>Rp {{ number_format($item['data']->transaksi_service->biaya_service, 0, ',', '.') }}</td>
                            <td style="text-align: center;">-</td>
                            <td>Rp {{ number_format($item['data']->transaksi_service->biaya_service, 0, ',', '.') }}</td>
                            <td></td>

                        @elseif($item['type'] === 'sparepart')

                            @foreach($item['data']->transaksi_service->sparepart_service as $index => $sparepart)

                                @if($index > 0)
                                    </tr>
                                    <tr>
                                @endif

                                <td style="text-align:left; width:30%; text-transform:capitalize;">
                                    &nbsp;{{ $sparepart->sparepart->nama_sparepart ?? '-' }}
                                </td>

                                <td style="text-align:center;">
                                    {{ $sparepart->jumlah }}
                                </td>

                                <td>
                                    Rp {{ number_format($sparepart->harga_jual_sparepart, 0, ',', '.') }}
                                </td>

                                <td>
                                    Rp {{ number_format($sparepart->diskon ?? 0, 0, ',', '.') }}
                                </td>

                                <td>
                                    Rp
                                    {{ number_format($sparepart->subtotal ?? ($sparepart->jumlah * $sparepart->harga_jual_sparepart), 0, ',', '.') }}
                                </td>

                                <td></td>

                            @endforeach
                        @else
                            <!-- Baris Service Only -->
                            <td style="text-align:left; width:30%;text-transform:capitalize;">
                                &nbsp;{{ $customer_service->keterangan }}
                            </td>
                            <td style="text-align: center;">1</td>
                            <td>Rp {{ number_format($customer_service->total_dibayar, 0, ',', '.') }}</td>
                            <td style="text-align: center;">-</td>
                            <td>Rp {{ number_format($customer_service->total_dibayar, 0, ',', '.') }}</td>
                            <td></td>
                        @endif

                    @else
                        <!-- Baris Kosong -->
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                    @endif
                </tr>
            @endfor


        </tbody>

        <tr style="border: 1px solid black;">
            <td colspan="4" style="text-align: right;"><b>Total</b></td>
            <td style="border: 1px solid black;">Rp
                {{ number_format($customer_service->total_dibayar, 0, ',', '.') }}
            </td>
            <td></td>
        </tr>

    </table>

    <!-- Catatan -->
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
                    <li>Tidak disarankan untuk meng-charger langsung setelah pemakaian listrik, dianjurkan untuk
                        mendinginkan baterai minimal 20 menit terlebih dahulu.</li>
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