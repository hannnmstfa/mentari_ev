<x-app-layout>
    <div class="flex justify-between flex-wrap">
        <h1 class=" text-yellow-400 font-black text-3xl  ">Product & Stok </h1>

    </div>
    <div class="mb-4">
        <span class="text-lg font-semibold text-gray-700 dark:text-gray-300">
            Total Stok: {{ $stok->sum('stok') ?? 0 }}
        </span>
    </div>
    <div class="mb-4">
        <span class="text-lg font-semibold text-gray-700 dark:text-gray-300">
            Total Harga Beli : Rp {{ number_format($stok->sum('harga_beli') ?? 0, 0, ',', '.') }}
        </span>
    </div>
    <!-- Table -->
    <div class="relative  sm:rounded-lg p-1">
        <x-loader />
        <table id="myTable"
            class="hidden w-full text-sm rounded-lg shadow text-center rtl:text-right text-gray-500 dark:text-gray-400">
            <thead class="text-xs text-gray-700 uppercase bg-gray-200 dark:bg-gray-700 dark:text-gray-400">
                <tr>
                    <th scope="col" class="px-6 py-3 bg-yellow-100 text-center">No</th>
                    <th scope="col" class="px-6 py-3 bg-yellow-100 text-center">Kode Barang</th>
                    <th scope="col" class="px-6 py-3 bg-yellow-100 text-center">Nama</th>
                    <th scope="col" class="px-6 py-3 bg-yellow-100 text-center">Warna</th>
                    <th scope="col" class="px-6 py-3 bg-yellow-100 text-center">Gambar</th>
                    <th scope="col" class="px-6 py-3 bg-yellow-100 text-center">Stok</th>
                    <th scope="col" class="px-6 py-3 bg-yellow-100 text-center">Harga Beli</th>
                    <th scope="col" class="px-6 py-3 bg-yellow-100 text-center">Harga Jual</th>
                    <th scope="col" class="px-2 py-3 bg-yellow-100 text-center">Action</th>
                </tr>
            </thead>
            <tbody id="tbody">
                @foreach ($stok as $index => $item)
                    <tr class="odd:bg-white even:bg-green-100 border-b text-center dark:bg-gray-800 dark:border-gray-700">
                        <th scope="row" class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap dark:text-white">
                            {{ $loop->iteration }}
                        </th>
                        <td class="px-6 py-4">{{ $item->kode_barang }}</td>
                        <td class="px-6 py-4">{{ $item->nama }}</td>
                        <td class="px-6 py-4">{{ $item->warna }}</td>
                        <td class="px-6 py-4">
                            @if(!$item->gambar)
                                <p class="m-0">-</p>
                            @else
                                <img src="{{ asset('/storage/img/' . $item->gambar) }}" class="h-16" alt="stok">
                            @endif
                        </td>
                        <td class="px-6 py-4">{{ $item->stok }}</td>
                        <td class="px-6 py-4">Rp {{ number_format($item->harga_beli, 0, ',', '.') }}</td>
                        <td class="px-6 py-4">Rp {{ number_format($item->harga_jual, 0, ',', '.') }}</td>
                        <td class="px-2 py-4">
                            <div class="flex gap-2">
                                <a href="{{ route('stok.edit', $item->id) }}"
                                    class="font-medium px-2 py-1 border border-blue-600 rounded-md text-blue-600 dark:text-blue-500 hover:underline">Edit</a>
                                <a data-confirm-delete2="true"
                                    data-caption="Apakah Anda yakin ingin menghapus data dengan kode produk <strong>{{ $item->kode_barang }}</strong>?"
                                    href="{{ route('stok.destroy', $item->id) }}">
                                    <button class=" px-2 py-1 font-medium bg-red-600 text-white rounded-md">Hapus</button>
                                </a>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</x-app-layout>
<x-simple-datatables />