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
                <tr class="odd:bg-white even:bg-green-100 border-b dark:bg-gray-800 dark:border-gray-700">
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
                                <button data-modal-target="edit-{{ $loop->iteration }}"
                                    data-modal-toggle="edit-{{ $loop->iteration }}"
                                    class="font-medium px-2 py-1 border text-nowrap border-blue-600 rounded-md text-blue-600 dark:text-blue-500 hover:underline">
                                    Update
                                </button>
                            @else
                            -
                            @endif
                        </div>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
    @foreach ($tagihan as $edit)
        <div id="edit-{{ $loop->iteration }}" data-modal-backdrop="static" tabindex="-1" aria-hidden="true"
            class="hidden overflow-y-auto overflow-x-hidden fixed top-0 right-0 left-0 z-50 justify-center items-center w-full md:inset-0 h-[calc(100%-1rem)] max-h-full">
            <div class="relative p-4 w-full max-w-xl max-h-full">
                <!-- Modal content -->
                <div class="relative bg-gray-50 border rounded-lg shadow-sm p-4 md:p-6">
                    <!-- Modal header -->
                    <div class="flex items-center justify-between border-b border-gray-300 pb-4 md:pb-5">
                        <h3 class="text-xl font-medium text-heading">
                            Update Pembayaran Tagihan
                        </h3>
                        <button type="button"
                            class="text-body bg-transparent hover:bg-neutral-tertiary hover:text-heading rounded-base text-sm w-9 h-9 ms-auto inline-flex justify-center items-center"
                            data-modal-hide="edit-{{ $loop->iteration }}">
                            <svg class="w-5 h-5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24"
                                height="24" fill="none" viewBox="0 0 24 24">
                                <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M6 18 17.94 6M18 18 6.06 6" />
                            </svg>
                            <span class="sr-only">Close modal</span>
                        </button>
                    </div>
                    <!-- Modal body -->
                    <form class="py-2 md:py-4" method="post" action="{{ route('tagihan.update', $edit->id) }}">
                        @csrf
                        @method('PUT')
                        <div class="w-full border rounded-xl p-2 bg-orange-300 flex justify-center items-center">
                            <p class="text-xs">Sisa Tagihan yang perlu dibayar: <span
                                    class="font-bold italic">Rp{{ number_format($edit->tagihan) }}</span> / dapat dicicil
                                kembali</p>
                        </div>
                        <div class="mb-3">
                            <label for="nama" class="text-xs text-gray-500 ms-2">Nama Pelanggan</label>
                            <input type="text" value="{{ $edit->transaksi_jual->pembeli->nama_pembeli }}"
                                class="block w-full rounded-xl border-gray-300" readonly disabled>
                        </div>
                        <div class="mb-3">
                            <label for="nominal" class="text-xs text-gray-500 ms-2">Nominal Pembayaran</label>
                            <input type="number" name="nominal" placeholder="Masukkan nominal pembayaran" min="1"
                                value="{{ old('nominal') }}" class="block w-full rounded-xl border-gray-300">
                        </div>
                        <hr class="py-3">
                        <div class="flex justify-end items-center gap-3">
                            <button type="button" data-modal-hide="edit-{{ $loop->iteration }}"
                                class="bg-gray-500 p-3 rounded text-sm font-semibold text-white hover:opacity-80">Batal</button>
                            <button type="submit"
                                class="bg-yellow-400 p-3 rounded text-sm font-semibold text-white hover:opacity-80">Simpan</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endforeach
    <x-simple-datatables />
</div>