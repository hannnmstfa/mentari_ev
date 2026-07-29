<x-app-layout>
    <div class="flex justify-between mb-4 items-center">
        <h1 class="text-yellow-400 font-black text-3xl">Transaksi Penjualan Sepeda</h1>
        <div class="mb-1">
            <a href="{{ route('transaksi_jual.create') }}"
                class="text-gray-100 bg-blue-600 hover:opacity-80 rounded-md  font-semibold text-nowrap text-decoration-none px-2 h-max py-1">+
                Input</a>
        </div>
    </div>
    <!-- Table -->
    <div class="relative sm:rounded-lg">
        <div id="loader">
            <x-loader />
        </div>
        <table id="myTable" class="hidden w-full text-sm text-center rtl:text-right text-gray-500 dark:text-gray-400">
            <thead class="text-xs text-gray-700 uppercase bg-gray-200 dark:bg-gray-700 dark:text-gray-400">
                <tr>
                    <th scope="col" class="px-6 py-3 bg-yellow-100 text-center">No</th>
                    <th scope="col" class="px-6 py-3 bg-yellow-100 text-center">Nama Pembeli</th>
                    <th scope="col" class="px-6 py-3 bg-yellow-100 text-center">Produk</th>
                    <th scope="col" class="px-6 py-3 bg-yellow-100 text-center">Warna</th>
                    <th scope="col" class="px-6 py-3 bg-yellow-100 text-center">Harga Jual</th>
                    <th scope="col" class="px-6 py-3 bg-yellow-100 text-center">Jumlah</th>
                    <th scope="col" class="px-6 py-3 bg-yellow-100 text-center">Total Harga</th>
                    <th scope="col" class="px-6 py-3 bg-yellow-100 text-center">Diskon</th>
                    <th scope="col" class="px-6 py-3 bg-yellow-100 text-center">Subtotal Bayar</th>
                    <th scope="col" class="px-6 py-3 bg-yellow-100 text-center">Metode Pembayaran</th>
                    <th scope="col" class="px-6 py-3 bg-yellow-100 text-center">Status</th>
                    <th scope="col" class="px-6 py-3 bg-yellow-100 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($transaksi_jual as $item)
                    <tr class="odd:bg-white even:bg-green-100 border-b text-center dark:bg-gray-800 dark:border-gray-700">
                        <td class="px-6 py-4">{{ $loop->iteration }}</td>
                        <td class="px-6 py-4 text-nowrap">{{ $item->pembeli->nama_pembeli }}</td>
                        <td class="px-6 py-4 text-nowrap">{{ $item->product->nama }}</td>
                        <td class="px-6 py-4">{{ $item->product->warna }}</td>
                        <td class="px-6 py-4 text-nowrap">Rp
                            {{ number_format($item->product->harga_jual, 0, ',', '.') }}
                        </td>
                        <td class="px-6 py-4">{{ $item->jumlah }}</td>
                        <td class="py-4">
                            @if($item->jumlah && $item->product->harga_jual)
                                Rp
                                {{ number_format($item->jumlah * $item->product->harga_jual, 0, ',', '.') }}
                            @else
                                -
                            @endif
                        </td>
                        <td class="px-6 py-4 text-nowrap">Rp {{number_format($item->diskon, 0, ',', '.') }}</td>
                        <td class="px-6 py-4 text-nowrap">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
                        <td class="px-6 py-4">{{ $item->metode_pembayaran }}</td>
                        <td class="px-6 py-4 ">
                            <span
                                class=" {{ $item->status == 'lunas' ? 'bg-green-500 text-white px-2 py-1 rounded-full' : 'bg-red-500 text-white px-2 py-1 rounded-full' }}">
                                {{ $item->status }}
                            </span>
                        </td>
                        <td class="px-6 py-4">
                            <a href="{{ route('transaksi_jual.destroy', $item->id) }}" data-confirm-delete2="true" data-caption="Apakah anda yakin ingin menghapus data penjualan ini?">
                                <button class="px-2 py-1 font-medium bg-red-600 text-white rounded-md">Hapus</button>
                            </a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</x-app-layout>
<x-simple-datatables />