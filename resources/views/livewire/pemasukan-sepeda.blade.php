<div>
    <style>
        #my-popover::backdrop {
            background: rgba(8, 6, 0, 0.5);
        }

        #my-popover {
            z-index: 9999;
        }
    </style>
    <div class="flex justify-between items-center">
        <h1 class=" text-yellow-400 font-black text-3xl mb-3 ">Pemasukan Sepeda</h1>
        @if (Auth::user()->role == 'superadmin')
            <button popovertarget="my-popover"
                class="trigger-btn bg-red-600 text-gray-100 my-2 text-xs font-semibold rounded-md p-2"> <i
                    class="fa-solid fa-clock-rotate-left"></i> History
                Hapus </button>
        @endif
    </div>
    <div id="my-popover" popover
        class="fixed top-0 right-0 h-4/5 min-w-[300px] w-full md:max-w-screen-xl p-3 bg-white border border-blue-600 overflow-auto shadow-lg rounded-md">
        <h2 class=" font-bold  text-2xl">History Transaksi</h2>
        <div class="relative">
            <x-loader id="loader2" />
            <table id="myTable2"
                class="hidden w-full text-sm  text-center rtl:text-right text-gray-500 dark:text-gray-400">
                <thead class="text-xs text-gray-700 uppercase bg-gray-200 dark:bg-gray-700 dark:text-gray-400">
                    <tr>
                        <th scope="col" class="px-3 py-3 bg-yellow-200 text-center">No</th>
                        <th scope="col" class="py-3 bg-yellow-200 text-center">Tanggal</th>
                        <th scope="col" class="py-3 bg-yellow-200 text-center">No Pembelian</th>
                        <th scope="col" class="py-3 bg-yellow-200 text-center">Nama Pembeli</th>
                        <th scope="col" class="py-3 bg-yellow-200 text-center">Produk</th>
                        <th scope="col" class="py-3 bg-yellow-200 text-center">Diskon</th>
                        <th scope="col" class="py-3 bg-yellow-200 text-center">SubTotal</th>
                        <th scope="col" class="py-3 bg-yellow-200 text-center">Total Bayar</th>
                        <th scope="col" class="py-3 bg-yellow-200 text-center">Jumlah Bayar</th>
                        <th scope="col" class="py-3 bg-yellow-200 text-center">Metode Bayar</th>
                        <th scope="col" class="py-3 bg-yellow-200 text-center">Status</th>
                        <th scope="col" class="py-3 px-3 bg-yellow-200 text-center">TGL DIHAPUS</th>
                    </tr>
                </thead>
                <tbody id="tbody" class="text-center">
                @foreach ($history_hapus as $item)
                    @php
                        $products = $item->transaksi_jual->transaksi_jual_items;
                    @endphp
                    <tr class="odd:bg-white even:bg-green-100 border-b text-center dark:bg-gray-800 dark:border-gray-700">
                        <td class="px-3 ">{{ $loop->iteration }}</td>
                        <td class=" text-nowrap">
                            {{ \Carbon\Carbon::parse($item->updated_at)->isoFormat('ddd, DD MMM YYYY') }}
                        </td>
                        <td class="">{{ $item->transaksi_jual->pembeli->no_pembelian }}</td>
                        <td class="">{{ $item->transaksi_jual->pembeli->nama_pembeli }}</td>
                        <td class=" text-nowrap text-xs">
                            @foreach ($products as $product)
                                <p>
                                    {{ $product->product->kode_barang }} -
                                    {{ $product->product->nama }}
                                    @Rp{{ number_format($product->harga, 0, ',', '.') }} (x{{ $product->jumlah }})
                                </p>
                            @endforeach
                        </td>
                        <td class=" text-xs text-nowrap">
                            @foreach ($products as $product)
                            <p>Rp {{ number_format($product->diskon, 0, ',', '.') }}</p>
                            @endforeach
                        </td>
                        <td class=" text-xs text-nowrap">
                            @foreach ($products as $product)
                            <p>Rp {{ number_format($product->subtotal, 0, ',', '.') }}</p>
                            @endforeach
                        </td>
                        <td class=" text-sm text-nowrap">Rp
                            {{ number_format($item->transaksi_jual->total_harga, 0, ',', '.') }}
                        </td>
                        <td class=" text-sm text-nowrap">Rp
                            {{ number_format($item->jumlah, 0, ',', '.') }}
                        </td>
                        <td class=" uppercase">{{ $item->transaksi_jual->metode_pembayaran }}</td>
                        <td class="">
                            <span
                                class="text-nowrap {{  $item->transaksi_jual->status == 'lunas' ? 'bg-green-500 text-white px-2 py-1 rounded-full' : 'bg-red-500 text-white px-2 py-1 rounded-full' }}">
                                {{ ucwords(str_replace('_', ' ', $item->transaksi_jual->status)) }}
                            </span>
                        </td>

                        <td class="px-2  text-center text-red-500 font-semibold">
                            {{ $item->deleted_at->isoFormat('ddd, DD MMM YYYY') }}
                        </td>
                    </tr>
                @endforeach
            </tbody>
            </table>
        </div>
    </div>
    <div class="flex flex-col md:flex-row justify-between items-start mb-3">
        <a href="{{ route('pemasukan.export', [
    'start_date' => $start_date,
    'end_date' => $end_date,
]) }}" class="text-gray-100 bg-green-600 hover:opacity-80 rounded-md mb-5 font-semibold text-xs flex w-max justify-center gap-2 px-3  py-2.5">
            <svg class="w-4 h-4 " aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                fill="none" viewBox="0 0 24 24">
                <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M19 10V4a1 1 0 0 0-1-1H9.914a1 1 0 0 0-.707.293L5.293 7.207A1 1 0 0 0 5 7.914V20a1 1 0 0 0 1 1h12a1 1 0 0 0 1-1v-2M10 3v4a1 1 0 0 1-1 1H5m5 6h9m0 0-2-2m2 2-2 2" />
            </svg>
            <span>Export Excel</span>
        </a>
        <form wire:submit.prevent="filter" class="flex justify-end items-end gap-2">
            <div>
                <label for="start_date" class="text-xs text-gray-500">Dari Tanggal</label>
                <input type="date" id="start_date" wire:model="start_date" class="block rounded-lg text-xs" required>
            </div>
            <div>
                <label for="end_date" class="text-xs text-gray-500">Sampai Tanggal</label>
                <input type="date" id="end_date" wire:model="end_date" class="block rounded-lg text-xs" required>
            </div>
            <button type="submit"
                class="bg-green-600 text-white font-semibold py-1 px-3 rounded-lg hover:opacity-85">Filter</button>
            <a href="{{ route('pemasukan.index') }}"
                class="{{ $start_date && $end_date ? '' : 'hidden' }} bg-yellow-400 text-white font-semibold py-1 px-3 rounded-lg hover:opacity-85">Hapus
                Filter</a>
        </form>
    </div>
    <div class="relative sm:rounded-lg">
        <x-loader id="loader" />
        <table id="myTable" class="hidden w-full text-sm text-center rtl:text-right text-gray-500 dark:text-gray-400">
            <thead class="text-xs text-gray-700 uppercase bg-gray-200 dark:bg-gray-700 dark:text-gray-400">
                <tr>
                    <th scope="col" class="px-3 py-3 bg-yellow-200 text-center">No</th>
                    <th scope="col" class="py-3 bg-yellow-200 text-center">Tanggal</th>
                    <th scope="col" class="py-3 bg-yellow-200 text-center">No Pembelian</th>
                    <th scope="col" class="py-3 bg-yellow-200 text-center">Nama Pembeli</th>
                    <th scope="col" class="py-3 bg-yellow-200 text-center">Produk</th>
                    <th scope="col" class="py-3 bg-yellow-200 text-center">Diskon</th>
                    <th scope="col" class="py-3 bg-yellow-200 text-center">SubTotal</th>
                    <th scope="col" class="py-3 bg-yellow-200 text-center">Total Bayar</th>
                    <th scope="col" class="py-3 bg-yellow-200 text-center">Jumlah Bayar</th>
                    <th scope="col" class="py-3 bg-yellow-200 text-center">Metode Bayar</th>
                    <th scope="col" class="py-3 bg-yellow-200 text-center">Status</th>
                    <th scope="col" class="py-3 bg-yellow-200 text-center">Action</th>
                </tr>
            </thead>
            <tbody id="tbody" class="text-center">
                @foreach ($pemasukan as $item)
                    @php
                        $products = $item->transaksi_jual->transaksi_jual_items;
                    @endphp
                    <tr class="odd:bg-white even:bg-green-100 border-b text-center dark:bg-gray-800 dark:border-gray-700">
                        <td class="px-3 ">{{ $loop->iteration }}</td>
                        <td class=" text-nowrap">
                            {{ \Carbon\Carbon::parse($item->created_at)->isoFormat('ddd, DD MMM YYYY') }}
                        </td>
                        <td class="">{{ $item->transaksi_jual->pembeli->no_pembelian }}</td>
                        <td class="">{{ $item->transaksi_jual->pembeli->nama_pembeli }}</td>
                        <td class=" text-nowrap text-xs">
                            @foreach ($products as $product)
                                <p>
                                    {{ $product->product->kode_barang }} -
                                    {{ $product->product->nama }}
                                    @Rp{{ number_format($product->harga, 0, ',', '.') }} (x{{ $product->jumlah }})
                                </p>
                            @endforeach
                        </td>
                        <td class=" text-xs text-nowrap">
                            @foreach ($products as $product)
                            <p>Rp {{ number_format($product->diskon, 0, ',', '.') }}</p>
                            @endforeach
                        </td>
                        <td class=" text-xs text-nowrap">
                            @foreach ($products as $product)
                            <p>Rp {{ number_format($product->subtotal, 0, ',', '.') }}</p>
                            @endforeach
                        </td>
                        <td class=" text-sm text-nowrap">Rp
                            {{ number_format($item->transaksi_jual->total_harga, 0, ',', '.') }}
                        </td>
                        <td class=" text-sm text-nowrap">Rp
                            {{ number_format($item->jumlah, 0, ',', '.') }}
                        </td>
                        <td class=" uppercase">{{ $item->transaksi_jual->metode_pembayaran }}</td>
                        <td class="">
                            <span
                                class="text-nowrap {{  $item->transaksi_jual->status == 'lunas' ? 'bg-green-500 text-white px-2 py-1 rounded-full' : 'bg-red-500 text-white px-2 py-1 rounded-full' }}">
                                {{ ucwords(str_replace('_', ' ', $item->transaksi_jual->status)) }}
                            </span>
                        </td>

                        <td class="px-2  text-center">
                            <div class="flex justify-center gap-2">
                                <a href="{{ route('nota.cetak.pembelian', $item->transaksi_jual->pembeli->no_pembelian) }}"
                                    class="font-medium px-2 py-1 border border-blue-600 rounded-md text-blue-600 dark:text-blue-500 hover:underline">
                                    Cetak
                                </a>
                                <a href="{{ route('pemasukan.destroy', $item->id) }}" data-confirm-delete2="true"
                                    data-caption="Apakah Anda yakin ingin menghapus data ini?">
                                    <button class="px-2 py-1 font-medium bg-red-600 text-white rounded-md">Hapus</button>
                                </a>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <x-simple-datatables />
</div>