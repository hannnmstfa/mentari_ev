<x-app-layout>
    <div class="flex justify-between flex-wrap mb-2">
        <h1 class=" text-yellow-400 font-black text-3xl mb-3 ">Sparepart Masuk</h1>
        <a href=" {{route('barang_masuk_sparepart.create')}}"
            class=" text-gray-100 bg-blue-600 hover:opacity-80 rounded-md font-semibold text-decoration-none px-2 h-max py-1">
            + Input
        </a>
    </div>
    <div class="mb-4">
        <span class="text-lg font-semibold text-gray-700 dark:text-gray-300">
            Total Jumlah Sparepart Masuk: {{ $barangMasukPart->sum('jumlah') ?? 0 }}
        </span>
    </div>
    <div class="mb-4">
        <span class="text-lg font-semibold text-gray-700 dark:text-gray-300">
            Total Bayar: Rp {{ number_format($barangMasukPart->sum('total_bayar') ?? 0, 0, ',', '.')}}
        </span>
    </div>
    <div class="relative sm:rounded-lg">
        <div id="loader">
            <x-loader/>
        </div>
        <table id="myTable" class="hidden w-full text-sm text-center rtl:text-right text-gray-500 dark:text-gray-400">
            <thead class="text-xs text-gray-700 uppercase bg-gray-200 dark:bg-gray-700 dark:text-gray-400">
                <tr>
                    <th scope="col" class="px-6 py-3 bg-yellow-100 text-center">No</th>
                    <th scope="col" class="px-6 py-3 bg-yellow-100 text-center">Tanggal Masuk</th>
                    <th scope="col" class="px-6 py-3 bg-yellow-100 text-center">Kode Sparepart</th>
                    <th scope="col" class="px-6 py-3 bg-yellow-100 text-center">Nama Sparepart</th>
                    <th scope="col" class="px-6 py-3 bg-yellow-100 text-center">Gambar</th>
                    <th scope="col" class="px-6 py-3 bg-yellow-100 text-center">Jumlah Sparepart</th>
                    <th scope="col" class="px-6 py-3 bg-yellow-100 text-center">Harga Beli</th>
                    <th scope="col" class="px-6 py-3 bg-yellow-100 text-center">Total Bayar</th>
                    <th scope="col" class="px-6 py-3 bg-yellow-100 text-center">Action</th>
                </tr>
            </thead>
            <tbody id="tbody" class="text-center">
                @foreach ($barangMasukPart as $item)
                    <tr class="odd:bg-white even:bg-green-100 border-b text-center dark:bg-gray-800 dark:border-gray-700">
                        <td class="px-6 py-4">{{ $loop->iteration }}</td>
                                                <td class="px-6 py-4">
                            <p class="text-nowrap font-semibold">
                                {{ \Carbon\Carbon::parse($item->created_at)->isoFormat('ddd, DD MMM YYYY') }}
                            </p>

                            @if ($item->created_at != $item->updated_at)
                                <p class="text-xs text-gray-400">Terakhir diedit: <span
                                        class="text-nowrap">{{ $item->updated_at->isoFormat('dddd, DD MMM YYYY') }}</span></p>
                            @endif
                        </td>
                        <td class="px-6 py-4">{{ $item->sparepart->kode_sparepart }}</td>
                        <td class="px-6 py-4">{{ $item->sparepart->nama_sparepart }}</td>
                        <td class="px-6 py-4 text-center">
                            @if($item->sparepart->gambar_sparepart == null)
                                <p class="m-0">-</p>
                            @else
                                <img src="{{ asset('/storage/img/' . $item->sparepart->gambar_sparepart) }}" class="h-16" alt="sparepart">
                            @endif
                        </td>
                        <td class="px-6 py-4 text-center">{{ $item->jumlah }}</td>
                        <td class="px-6 py-4 text-center">Rp {{ number_format($item->harga_beli, 0, ',', '.') }}</td>
                        <td class="px-6 py-4 text-center">Rp {{ number_format($item->total_bayar, 0, ',', '.') }}</td>
                        <td class="px-6 py-4">
                            <div class="flex gap-2">
                                <a href="{{ route('barang_masuk_sparepart.edit', $item->id) }}"
                                    class="font-medium px-2 py-1 border border-blue-600 rounded-md text-blue-600 dark:text-blue-500 hover:underline">Edit</a>
                                <a data-confirm-delete2="true"
                                    data-caption="Apakah Anda yakin ingin menghapus sparepart dengan kode <strong>{{ $item->sparepart->kode_sparepart }}</strong>?"
                                    href="{{ route('barang_masuk_sparepart.destroy', $item->id) }}">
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
<x-simple-datatables/>