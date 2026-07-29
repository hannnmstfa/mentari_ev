<div class="relative h-max  sm:rounded-lg ">
    <form wire:submit.prevent="filter" class="flex justify-end items-end gap-2 mb-5">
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
        <a href="{{ route('tagihan.index') }}"
            class="{{ $start_date && $end_date ? '' : 'hidden' }} bg-yellow-400 text-white font-semibold py-1 px-3 rounded-lg hover:opacity-85">Hapus
            Filter</a>
    </form>
    <x-loader />
    <table id="myTable" class="hidden w-full text-sm text-center  rtl:text-right  text-gray-500 dark:text-gray-400">
        <thead class="text-xs text-gray-700 uppercase bg-gray-200 dark:bg-gray-700 dark:text-gray-400">
            <tr>
                <th scope="col" class="px-3 py-3 bg-yellow-100 text-center">No</th>
                <th scope="col" class="px-3 py-3 bg-yellow-100 text-center">Tanggal transaksi</th>
                <th scope="col" class="px-3 py-3 bg-yellow-100 text-center">Nama Pembeli</th>
                <th scope="col" class="px-3 py-3 bg-yellow-100 text-center">Produk</th>
                <th scope="col" class="px-3 py-3 bg-yellow-100 text-center">Warna</th>
                <th scope="col" class="px-3 py-3 bg-yellow-100 text-center">Harga Jual</th>
                <th scope="col" class="px-3 py-3 bg-yellow-100 text-center">Jumlah</th>
                <th scope="col" class="px-3 py-3 bg-yellow-100 text-center">Diskon</th>
                <th scope="col" class="px-3 py-3 bg-yellow-100 text-center">Total Dibayar</th>
                <th scope="col" class="px-3 py-3 bg-yellow-100 text-center">Metode Pembayaran</th>
                <th scope="col" class="px-3 py-3 bg-yellow-100 text-center">Sisa Tagihan</th>
                <th scope="col" class="px-3 py-3 bg-yellow-100 text-center">Tanggal Pelunasan</th>
                <th scope="col" class="px-3 py-3 bg-yellow-100 text-center">Status</th>
                <th scope="col" class="px-3 py-3 bg-yellow-100 text-center">Aksi</th>
            </tr>
        </thead>
        <tbody id="tbody">
            @foreach ($tagihan as $item)
                <tr class=" border-b dark:bg-gray-800 dark:border-gray-700">
                    <td class="px-3 text-center py-1">{{ $loop->iteration }}</td>
                    <td class=" w-max text-center">{{ $item->created_at->isoFormat('ddd, DD MMM YYYY') }}</td>
                    <td class="px-3  text-center">{{ $item->transaksi_jual->pembeli->nama_pembeli }}</td>
                    <td class="px-3 text-nowrap py-1 text-center">
                        @foreach ($item->transaksi_jual->transaksi_jual_items as $transaksiItems)
                            <p>{{ $transaksiItems->product->nama }}</p>
                        @endforeach
                    </td>
                    <td class="px-3  text-center">
                        @foreach ($item->transaksi_jual->transaksi_jual_items as $transaksiItems)
                            <p>{{ $transaksiItems->product->warna }}</p>
                        @endforeach
                    </td>
                    <td class="px-3  text-nowrap text-center">
                        @foreach ($item->transaksi_jual->transaksi_jual_items as $transaksiItems)
                            <p>Rp {{ number_format($transaksiItems->harga, 0, ',', '.') }}</p>
                        @endforeach
                    </td>
                    <td class="px-3  text-center">
                        @foreach ($item->transaksi_jual->transaksi_jual_items as $transaksiItems)
                        <p>{{ $transaksiItems->jumlah }}</p>
                        @endforeach
                    </td>
                    <td class="px-3 text-nowrap text-center">
                        @foreach ($item->transaksi_jual->transaksi_jual_items as $transaksiItems)
                            <p>Rp {{ number_format($transaksiItems->diskon, 0, ',', '.') }}</p>
                        @endforeach
                    </td>
                    <td class="px-3  text-nowrap text-center">
                        Rp {{ number_format($item->transaksi_jual->total_harga - $item->tagihan, 0, ',', '.') }}
                    </td>
                    <td class="px-3 uppercase text-center">
                        {{ $item->transaksi_jual->metode_pembayaran }}
                    </td>
                    <td class="z  w-max text-nowrap text-center">Rp
                        {{ number_format($item->tagihan, 0, ',', '.')}}
                    </td>
                    <td class="z  w-max text-center">
                        {{ $item->status == 'lunas' ? $item->updated_at->isoFormat('ddd, DD MMM YYYY') : '-' }}
                    </td>
                    <td class="px-3  w-max text-center">
                        @if($item->status == 'lunas')
                            <span class="bg-green-500 text-white px-2 py-1 rounded-full">
                                Lunas
                            </span>
                        @else
                            <span class="bg-red-500 text-white px-2 py-1 rounded-full text-nowrap">
                                Belum Lunas
                            </span>
                        @endif
                    </td>

                    <td class="px-3  text-center">
                        <div class="flex gap-2 mx-auto justify-center">
                            @if($item->status !== 'lunas')
                                <button onclick="updateStatus('{{ $item->id }}')"
                                    class="font-medium px-2 py-1 border text-nowrap border-blue-600 rounded-md text-blue-600 dark:text-blue-500 hover:underline">
                                    Update
                                </button>
                            @endif
                            <!-- <form action="{{ route('tagihan.destroy', $item->id) }}" method="POST"
                                                    onsubmit="return confirm('Apakah Anda yakin untuk menghapus?')"
                                                    style="display:inline-block;">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="px-2 py-1 bg-red-600 text-white rounded-md">Hapus</button>
                                                </form> -->
                        </div>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
    <x-simple-datatables />
</div>