<div>
    <div class="flex flex-col md:flex-row justify-between items-start mb-3">
        <div>
            <div class="mb-4">
                <span class="text-lg font-semibold text-gray-700 dark:text-gray-300">
                    Total Barang Masuk: {{ $barang_masuk->sum('jumlah') ?? 0}}
                </span>
            </div>
            <div class="mb-4">
                <span class="text-lg font-semibold text-gray-700 dark:text-gray-300">
                    Total Bayar: Rp {{ number_format($barang_masuk->sum('total_bayar') ?? 0, 0, ',', '.')}}
                </span>
            </div>
        </div>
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
            <a href="{{ route('barang_masuk.index') }}"
                class="{{ $start_date && $end_date ? '' : 'hidden' }} bg-yellow-400 text-white font-semibold py-1 px-3 rounded-lg hover:opacity-85">Hapus
                Filter</a>
        </form>
    </div>
    <p class="text-xs {{ $start_date && $end_date ? '' : 'hidden' }} text-gray-500 italic">Menampilkan data dari tanggal <span
            class="font-bold text-yellow-400">{{ \Carbon\Carbon::parse($start_date)->isoFormat('DD-MM-YYYY') }}</span>
        hingga <span
            class="font-bold text-yellow-400">{{ \Carbon\Carbon::parse($end_date)->isoFormat('DD-MM-YYYY') }}</span></p>
    <div class="relative sm:rounded-lg p-1">
        <div id="loader">
            <x-loader />
        </div>
        <table id="myTable" class="hidden w-full text-sm text-center rtl:text-right text-gray-500 dark:text-gray-400">
            <thead class="text-xs text-gray-700 uppercase bg-gray-200 dark:bg-gray-700 dark:text-gray-400">
                <tr>
                    <th scope="col" class="px-6 py-3 bg-yellow-100 text-center">No</th>
                    <th scope="col" class="px-6 py-3 bg-yellow-100 text-center">Tanggal Masuk</th>
                    <th scope="col" class="px-6 py-3 bg-yellow-100 text-center">Kode Barang</th>
                    <th scope="col" class="px-6 py-3 bg-yellow-100 text-center">Nama</th>
                    <th scope="col" class="px-6 py-3 bg-yellow-100 text-center">Warna</th>
                    <th scope="col" class="px-6 py-3 bg-yellow-100 text-center">Gambar</th>
                    <th scope="col" class="px-6 py-3 bg-yellow-100 text-center">Jumlah Brg</th>
                    <th scope="col" class="px-6 py-3 bg-yellow-100 text-center">Harga Beli</th>
                    <th scope="col" class="px-6 py-3 bg-yellow-100 text-center">Total Bayar</th>
                    <th scope="col" class="px-6 py-3 bg-yellow-100 text-center">Action</th>
                </tr>
            </thead>
            <tbody id="tbody" class="text-center">
                @foreach ($barang_masuk as $item)
                    <tr class="odd:bg-white even:bg-green-100 border text-center dark:bg-gray-800 dark:border-gray-700">
                        <th scope="row"
                            class="auto-no px-6 py-4 font-medium text-gray-900 whitespace-nowrap dark:text-white">
                            {{ $loop->iteration }}
                        </th>
                        <td class="px-6 py-4">
                            <p class="text-nowrap font-semibold">
                                {{ \Carbon\Carbon::parse($item->created_at)->isoFormat('ddd, DD MMM YYYY') }}
                            </p>

                            @if ($item->created_at != $item->updated_at)
                                <p class="text-xs text-gray-400">Terakhir diedit: <span
                                        class="text-nowrap">{{ $item->updated_at->isoFormat('dddd, DD MMM YYYY') }}</span></p>
                            @endif
                        </td>
                        <td class="px-6 py-4">{{ $item->product->kode_barang }}</td>
                        <td class="px-6 py-4">{{ $item->product->nama }}</td>
                        <td class="px-6 py-4">{{ $item->product->warna }}</td>
                        <td class="px-6 py-4 text-center">
                            @if($item->product->gambar == null)
                                <p class="m-0">-</p>
                            @else
                                <img src="{{ asset('/storage/img/' . $item->product->gambar) }}" class="h-16"
                                    alt="barang masuk">
                            @endif
                        </td>
                        <td class="px-6 py-4 text-center">{{ $item->jumlah }}</td>
                        <td class="px-6 py-4 text-center">Rp {{ number_format($item->harga_beli, 0, ',', '.') }}</td>
                        <td class="px-6 py-4 text-center">Rp {{ number_format($item->total_bayar, 0, ',', '.') }}</td>
                        <td class="px-6 py-4">
                            <div class="flex gap-2">
                                <a href="{{ route('barang_masuk.edit', $item->id) }}"
                                    class="font-medium px-2 py-1 border border-blue-600 rounded-md text-blue-600 dark:text-blue-500 hover:underline">Edit</a>
                                <a data-confirm-delete2="true"
                                    data-caption="Apakah Anda yakin ingin menghapus data dengan kode produk <strong>{{ $item->product->kode_barang }}</strong>?"
                                    href="{{ route('barang_masuk.destroy', $item->id) }}">
                                    <button class=" px-2 py-1 font-medium bg-red-600 text-white rounded-md">Hapus</button>
                                </a>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <x-simple-datatables/>
</div>