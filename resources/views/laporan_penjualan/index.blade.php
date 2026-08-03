<x-app-layout>
    <div class="flex justify-between mb-4 items-center">
        <h1 class="text-yellow-400 font-black text-3xl">Laporan Penjualan Laba</h1>
    </div>

    <!-- Date Filter Form -->
    <div class="pb-4">
        <form method="GET" action="{{ route('laporan-penjualan.index') }}">
            <div class="flex flex-wrap gap-4">
                <div class="flex-1 min-w-[200px]">
                    <label for="start_date" class="block mb-2 text-sm font-medium text-gray-900">Start Date:</label>
                    <input type="date" name="start_date"
                        class="bg-gray-50 w-full border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block p-2.5"
                        value="{{ $start_date }}">
                </div>
                <div class="flex-1 min-w-[200px]">
                    <label for="end_date" class="block mb-2 text-sm font-medium text-gray-900">End Date:</label>
                    <input type="date" name="end_date"
                        class="bg-gray-50 w-full border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block p-2.5"
                        value="{{ $end_date }}">
                </div>
                <div class="flex items-end">
                    <button type="submit" class="px-4 py-2 bg-yellow-400 text-white rounded-lg">Filter</button>
                </div>
            </div>
        </form>
    </div>

    <a href="{{ route('laporan-penjualan.export', ['start_date' => $start_date, 'end_date' => $end_date]) }}"
        class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 inline-block mb-3">
        <i class="fa-solid fa-file-spreadsheet mr-2 fa-lg"></i> Export to Excel
    </a>

    <!-- Table -->
    <div class="relative overflow-x-auto shadow-md sm:rounded-lg">
        <h2 class="text-lg font-semibold mb-4">Transaksi Sepeda</h2>
        <table class="w-full text-sm text-center rtl:text-right text-gray-500">
            <thead class="text-xs text-gray-700 uppercase bg-gray-200">
                <tr>
                    <th class="px-6 py-3">No</th>
                    <th class="px-6 py-3">Tanggal</th>
                    <th class="px-6 py-3">No Pembelian</th>
                    <th class="px-6 py-3">Nama Pembeli</th>
                    <th class="px-6 py-3">Produk</th>
                    <th class="py-3">Jumlah</th>
                    <th class="px-6 py-3">Harga Beli</th>
                    <th class="px-6 py-3">Harga Jual</th>
                    <th class="px-6 py-3">Diskon</th>
                    <th class="px-6 py-3">Total Bayar</th>
                    <th class="px-6 py-3">Laba</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($transaksi_jual as $item)
                    <tr class="bg-white border-b">
                        <td class="px-6 py-4">{{ $loop->iteration }}</td>
                        <td class="px-6 py-4 text-nowrap">{{ $item->created_at->format('d M Y') }}</td>
                        <td class="px-6 py-4 text-nowrap">{{ $item->pembeli->no_pembelian }}</td>
                        <td class="px-6 py-4 text-nowrap">{{ $item->pembeli->nama_pembeli }}</td>
                        <td class="px-6 py-4 text-nowrap">
                            @foreach ($item->transaksi_jual_items as $trxItem)
                                <p>{{ $trxItem->product->nama }}</p>
                            @endforeach
                        </td>
                        <td class=" py-4">
                            @foreach ($item->transaksi_jual_items as $trxItem)
                                <p>{{ $trxItem->jumlah }}</p>
                            @endforeach
                        </td>
                        <td class="px-6 py-4 text-nowrap">
                            @foreach ($item->transaksi_jual_items as $trxItem)
                                <p>Rp{{ number_format($trxItem->product->harga_beli, 0, ',', '.') }}</p>
                            @endforeach
                        </td>
                        <td class="px-6 py-4 text-nowrap">
                            @foreach ($item->transaksi_jual_items as $trxItem)
                                <p>Rp{{ number_format($trxItem->harga, 0, ',', '.') }}</p>
                            @endforeach
                        </td>
                        <td class="px-6 py-4 text-nowrap">
                            @foreach ($item->transaksi_jual_items as $trxItem)
                                <p>Rp{{ number_format($trxItem->diskon, 0, ',', '.') }}</p>
                            @endforeach
                        </td>
                        <td class="px-6 py-4 text-nowrap">Rp {{ number_format($item->total_harga, 0, ',', '.') }}</td>
                        <td class="px-6 py-4 text-nowrap">
                            Rp{{ number_format($item->laba, 0, ',', '.') }}
                        </td>
                    </tr>
                @endforeach
            </tbody>
            <tfoot>
                <tr class="bg-gray-200">
                    <td colspan="10" class="text-right font-semibold px-6 py-4">Total Laba Sepeda</td>
                    <td class="px-6 py-4 font-semibold text-nowrap">Rp
                        {{ number_format($transaksi_jual->sum('laba') ?? 0, 0, ',', '.') }}
                    </td>
                </tr>
            </tfoot>
        </table>
    </div>
    <!-- Tabel Service -->
    <div class="relative overflow-x-auto mb-8 mt-4">
        <h2 class="text-lg font-semibold mb-4">Transaksi Service</h2>
        <table class="w-full text-sm text-center rtl:text-right text-gray-500">
            <thead class="text-xs text-gray-700 uppercase bg-gray-200">
                <tr>
                    <th class="px-6 py-3">No</th>
                    <th class="px-6 py-3">Tanggal</th>
                    <th class="px-6 py-3">No Service</th>
                    <th class="px-6 py-3">Nama Customer</th>
                    <th class="px-6 py-3">Sparepart</th>
                    <th class="py-3">Jumlah</th>
                    <th class="px-6 py-3">Harga Beli</th>
                    <th class="px-6 py-3">Harga Jual</th>
                    <th class="px-6 py-3">Diskon</th>
                    <th class="px-6 py-3">Biaya Service</th>
                    <th class="px-6 py-3">Total Bayar</th>
                    <th class="px-6 py-3">Laba</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($trx_service as $item)
                    <tr class="bg-white border-b">
                        <td class="px-6 py-4">{{ $loop->iteration }}</td>
                        <td class="px-6 py-4 text-nowrap">
                            {{ \Carbon\Carbon::parse($item->created_at)->format('d M Y') }}
                        </td>
                        <td class="px-6 py-4 text-nowrap">
                            {{ $item->customer_service->no_service }}
                        </td>
                        <td class="px-6 py-4 text-nowrap">
                            {{ $item->customer_service->nama_customer }}
                        </td>
                        <td class="px-6 py-4 text-nowrap">
                            @if ($item->is_sparepart)
                                @foreach ($item->sparepart_service as $sparepartItem)
                                    <p>{{ $sparepartItem->sparepart->nama_sparepart }}</p>
                                @endforeach
                            @else
                                -
                            @endif
                        </td>
                        <td class="py-4">
                            @if ($item->is_sparepart)
                                @foreach ($item->sparepart_service as $sparepartItem)
                                    <p>{{ $sparepartItem->jumlah }}</p>
                                @endforeach
                            @else
                                -
                            @endif
                        </td>
                        <td class="px-6 py-4 text-nowrap">
                            @if ($item->is_sparepart)
                                @foreach ($item->sparepart_service as $sparepartItem)
                                    <p>Rp{{ number_format($sparepartItem->sparepart->harga_beli_sparepart, 0, ',', '.') }}</p>
                                @endforeach
                            @else
                                -
                            @endif
                        </td>
                        <td class="px-6 py-4 text-nowrap">
                            @if ($item->is_sparepart)
                                @foreach ($item->sparepart_service as $sparepartItem)
                                    <p>Rp{{ number_format($sparepartItem->harga_jual_sparepart, 0, ',', '.') }}</p>
                                @endforeach
                            @else
                                -
                            @endif
                        </td>
                        <td class="px-6 py-4 text-nowrap">
                            @if ($item->is_sparepart)
                                @foreach ($item->sparepart_service as $sparepartItem)
                                    <p>Rp{{ number_format($sparepartItem->diskon, 0, ',', '.') }}</p>
                                @endforeach
                            @else
                                -
                            @endif
                        </td>
                        <td class="px-6 py-4 text-nowrap">
                            Rp
                            {{ number_format($item->biaya_service, 0, ',', '.') }}
                        </td>
                        <td class="px-6 py-4 text-nowrap">
                            Rp
                            {{ number_format($item->total_harga, 0, ',', '.') }}
                        </td>
                        <td class="px-6 py-4 text-nowrap">
                            Rp {{ number_format($item->laba, 0, ',', '.') }}
                        </td>
                    </tr>
                @endforeach
            </tbody>
            <tfoot>
                <tr class="bg-gray-200">
                    <td colspan="11" class="text-right font-semibold px-6 py-4">Total Laba Service</td>
                    <td class="px-6 py-4 font-semibold text-nowrap">Rp
                        {{ number_format($trx_service->sum('laba') ?? 0, 0, ',', '.') }}
                    </td>
                </tr>
            </tfoot>
        </table>
    </div>
    <!-- Tabel Data Pengeluaran -->
    <div class=" relative overflow-x-auto mb-8 mt-4">
        <h2 class="text-lg font-semibold mb-4">Data Pengeluaran</h2>
        <table class="w-full text-sm text-center rtl:text-right text-gray-500">
            <thead class="text-xs text-gray-700 uppercase bg-gray-200">
                <tr>
                    <th class="px-6 py-3">No</th>
                    <th class="px-6 py-3">Tanggal</th>
                    <th class="px-6 py-3">Deskripsi</th>
                    <th class="px-6 py-3">Jumlah</th>
                    <th class="px-6 py-3">Nominal</th>
                    <th class="px-6 py-3">Total</th>
                </tr>
            </thead>
            <tbody>
                @foreach($pengeluarans as $item)
                    <tr class="bg-white border-b">
                        <td class="px-6 py-4">{{ $loop->iteration }}</td>
                        <td class="px-6 py-4 text-nowrap">{{ $item->created_at->format('d M Y') }}</td>
                        <td class="px-6 py-4">{{ $item->deskripsi_pengeluaran }}</td>
                        <td class="px-6 py-4">{{ $item->jumlah }}</td>
                        <td class="px-6 py-4 text-nowrap">Rp {{ number_format($item->nominal, 0, ',', '.') }}</td>
                        <td class="px-6 py-4 text-nowrap text-red-600">Rp {{ number_format($item->total, 0, ',', '.') }}
                        </td>
                    </tr>
                @endforeach
            </tbody>
            <tfoot>
                <tr class="bg-gray-200">
                    <td colspan="5" class="text-right font-semibold px-6 py-4">Total Pengeluaran</td>
                    <td class="px-6 py-4 font-semibold text-red-600">Rp
                        {{ number_format($pengeluarans->sum('total') ?? 0, 0, ',', '.') }}
                    </td>
                </tr>
            </tfoot>
        </table>
    </div>
    <!-- Total Laba -->
        <div class="relative overflow-x-auto mb-8 mt-4">
            <h2 class="text-lg font-semibold mb-4">Ringkasan Laba</h2>
            <table class="w-full text-sm text-center rtl:text-right text-gray-500">
                <thead class="text-xs text-gray-700 uppercase bg-gray-200">
                    <tr>
                        <th class="px-6 py-3 text-left">Keterangan</th>
                        <th class="px-6 py-3">Jumlah</th>
                    </tr>
                </thead>
                <tbody>
                    <tr class="bg-white border-b">
                        <td class="px-6 py-4 text-left">Total Laba Sepeda</td>
                        <td class="px-6 py-4 text-nowrap">Rp {{ number_format($transaksi_jual->sum('laba') ?? 0, 0, ',', '.') }}</td>
                    </tr>
                    <tr class="bg-white border-b">
                        <td class="px-6 py-4 text-left">Total Laba Service</td>
                        <td class="px-6 py-4 text-nowrap">Rp {{ number_format($trx_service->sum('laba') ?? 0, 0, ',', '.') }}</td>
                    </tr>
                    <tr class="bg-white border-b">
                        <td class="px-6 py-4 text-left font-semibold">Total Laba Sepeda & Service Sparepart</td>
                        <td class="px-6 py-4 text-nowrap font-semibold">Rp
                            {{ number_format($transaksi_jual->sum('laba') + $trx_service->sum('laba'), 0, ',', '.') }}
                        </td>
                    </tr>
                    <tr class="bg-white border-b">
                        <td class="px-6 py-4 text-left">Total Pengeluaran</td>
                        <td class="px-6 py-4 text-nowrap text-red-600">Rp
                            {{ number_format($pengeluarans->sum('total') ?? 0, 0, ',', '.') }}
                        </td>
                    </tr>
                </tbody>
                <tfoot>
                    <tr class="bg-gray-200">
                        <td class="px-6 py-4 text-left font-semibold">Laba Bersih</td>
                        <td
                            class="px-6 py-4 font-semibold text-nowrap {{ $labaBersih ?? 0 < 0 ? 'text-red-600' : 'text-green-600' }}">
                            Rp {{ number_format($transaksi_jual->sum('laba') + $trx_service->sum('laba') - $pengeluarans->sum('total'), 0, ',', '.') }}
                        </td>
                    </tr>
                </tfoot>
            </table>
        </div>
</x-app-layout>