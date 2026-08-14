<x-app-layout>
    <h1 class=" text-yellow-400 font-black text-3xl mb-3 ">Stok Sparepart</h1>
    <div class="mb-4">
        <span class="text-lg font-semibold text-gray-700 dark:text-gray-300">
            Total Stok: {{ $sparepart->sum('stok_sparepart') ?? 0 }}
        </span>
    </div>
    <div class="mb-4">
        <span class="text-lg font-semibold text-gray-700 dark:text-gray-300">
            Total Harga Beli : Rp {{ number_format($sparepart->sum('total_harga_beli') ?? 0, 0, ',', '.') }}
        </span>
    </div>
    <div class="relative sm:rounded-lg">
        <div id="loader">
            <x-loader />
        </div>
        <table id="myTable" class="hidden w-full text-sm text-center rtl:text-right text-gray-500 dark:text-gray-400">
            <thead class="text-xs text-gray-700 uppercase bg-gray-200 dark:bg-gray-700 dark:text-gray-400">
                <tr>
                    <th scope="col" class="px-6 py-3 bg-yellow-100 text-center">No</th>
                    <th scope="col" class="px-6 py-3 bg-yellow-100 text-center">Kode Sparepart</th>
                    <th scope="col" class="px-6 py-3 bg-yellow-100 text-center">Nama Sparepart</th>
                    <th scope="col" class="px-6 py-3 bg-yellow-100 text-center">Gambar Sparepart</th>
                    <th scope="col" class="px-6 py-3 bg-yellow-100 text-center">Jumlah Sparepart</th>
                    <th scope="col" class="px-6 py-3 bg-yellow-100 text-center">Harga Beli</th>
                    <th scope="col" class="px-6 py-3 bg-yellow-100 text-center">Harga Jual</th>
                    <th scope="col" class="px-6 py-3 bg-yellow-100 text-center">Action</th>
                </tr>
            </thead>
            <tbody id="tbody" class="text-center">
                @foreach ($sparepart as $item)
                    <tr class="odd:bg-white even:bg-green-100 border-b text-center dark:bg-gray-800 dark:border-gray-700">
                        <td class="px-6 py-4">{{ $loop->iteration }}</td>
                        <td class="px-6 py-4">{{ $item->kode_sparepart }}</td>
                        <td class="px-6 py-4">{{ $item->nama_sparepart }}</td>
                        <td class="px-6 py-4 text-center">
                            @if($item->gambar_sparepart == null)
                                <p class="m-0">-</p>
                            @else
                                <img src="{{ asset('/storage/img/' . $item->gambar_sparepart) }}" class="h-16" alt="sparepart">
                            @endif
                        </td>
                        <td class="px-6 py-4 text-center">{{ $item->stok_sparepart }}</td>
                        <td class="px-6 py-4 text-center">Rp
                            {{ number_format($item->harga_beli_sparepart, 0, ',', '.') }}
                        </td>
                        <td class="px-6 py-4 text-center">Rp
                            {{ number_format($item->harga_jual_sparepart, 0, ',', '.') }}
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex gap-2">
                                <a href="{{ route('stok_sparepart.edit', $item->id) }}"
                                    class="font-medium px-2 py-1 border border-blue-600 rounded-md text-blue-600 dark:text-blue-500 hover:underline">Edit</a>
                                <a data-confirm-delete2="true"
                                    data-caption="Apakah Anda yakin ingin menghapus sparepart dengan kode <strong>{{ $item->kode_sparepart }}</strong>?"
                                    href="{{ route('stok_sparepart.destroy', $item->id) }}">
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