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
        <h1 class=" text-yellow-400 font-black text-3xl mb-3 ">Pemasukan Service</h1>
        @if (Auth::user()->role == 'superadmin')
            <button popovertarget="my-popover"
                class="trigger-btn bg-red-600 text-gray-100 my-2 text-xs font-semibold rounded-md p-2"> <i
                    class="fa-solid fa-clock-rotate-left"></i> History
                Hapus </button>
        @endif
    </div>
    <div id="my-popover" tabindex="1" popover
        class="fixed top-0 right-0  min-w-[300px] w-full md:max-w-screen-xl p-3 bg-white border overflow-auto border-blue-600 shadow-lg rounded-md">
        <h2 class=" font-bold py-2 text-2xl">History Transaksi</h2>
        <table id="myTable2"
            class="hidden w-full text-sm overflow-auto text-center rtl:text-right text-gray-500 dark:text-gray-400">
            <thead class="text-xs uppercase bg-gray-200 dark:bg-gray-700 dark:text-gray-400">
                <tr>
                    <th scope="col" class="px-3 py-3 bg-yellow-100">No</th>
                    <th scope="col" class="py-3 px-3 bg-yellow-100">Tanggal</th>
                    <th scope="col" class="px-3 py-3 bg-yellow-100">No Service</th>
                    <th scope="col" class="py-3 px-3 bg-yellow-100">Nama Customer</th>
                    <th scope="col" class="py-3 px-3 bg-yellow-100">Sparepart</th>
                    <th scope="col" class="py-3 px-3 bg-yellow-100">Harga Sparepart</th>
                    <th scope="col" class="py-3 px-3 bg-yellow-100">Diskon</th>
                    <th scope="col" class="py-3 px-3 bg-yellow-100">Subtotal Harga</th>
                    <th scope="col" class="py-3 px-3 bg-yellow-100">Biaya Service</th>
                    <th scope="col" class="py-3 px-3 bg-yellow-100">Total Bayar</th>
                    <th scope="col" class="py-3 px-3 bg-yellow-100">Tgl Dihapus</th>
                </tr>
            </thead>
            <tbody id="tbody" class="text-center">
                @foreach ($history_hapus as $data)
                    @php
                        $spareparts = $data->transaksi_service->sparepart_service;
                    @endphp
                    <tr class="odd:bg-white even:bg-green-100 border text-center dark:bg-gray-800 dark:border-gray-700">
                        <td>{{ $loop->iteration }}</td>

                        <td>
                            {{ \Carbon\Carbon::parse($data->created_at)->isoFormat('ddd, DD MMM YYYY') }}
                        </td>

                        <td>
                            {{ $data->customer_service->no_service }}
                        </td>

                        <td>
                            {{ $data->customer_service->nama_customer }}
                        </td>

                        <td>
                            @foreach ($spareparts as $sparepart)
                                <p class="text-nowrap">
                                    {{ $sparepart->sparepart->nama_sparepart }}
                                    (x{{ $sparepart->jumlah }})
                                </p>
                            @endforeach
                        </td>

                        <td>
                            @foreach ($spareparts as $sparepart)
                                <p class="text-nowrap">Rp {{ number_format($sparepart->harga_jual_sparepart, 0, ',', '.') }}</p>
                            @endforeach
                        </td>

                        <td>
                            @foreach ($spareparts as $sparepart)
                                <p class="text-nowrap">Rp {{ number_format($sparepart->diskon, 0, ',', '.') }}</p>
                            @endforeach
                        </td>
                        <td>
                            Rp
                            {{ number_format($data->transaksi_service->sparepart_service->sum('subtotal'), 0, ',', '.') }}
                        </td>

                        <td>
                            Rp {{ number_format($data->transaksi_service->biaya_service, 0, ',', '.') }}
                        </td>

                        <td>
                            Rp {{ number_format($data->customer_service->total_dibayar, 0, ',', '.') }}
                        </td>
                        <td class="text-red-500 font-semibold">{{ $data->deleted_at->isoFormat('ddd, DD MMM YYYY') }}
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div class="flex flex-col md:flex-row justify-between items-start mb-3">
        <a href="{{ route('pemasukan_service.export', [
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
            <a href="{{ route('pemasukan_service.index') }}"
                class="{{ $start_date && $end_date ? '' : 'hidden' }} bg-yellow-400 text-white font-semibold py-1 px-3 rounded-lg hover:opacity-85">Hapus
                Filter</a>
        </form>
    </div>
    <div class="relative sm:rounded-lg">
        <div id="loader">
            <x-loader />
        </div>
        <table id="myTable" class="hidden w-full text-sm text-center rtl:text-right text-gray-500 dark:text-gray-400">
            <thead class="text-xs text-gray-700 uppercase bg-gray-200 dark:bg-gray-700 dark:text-gray-400">
                <tr>
                    <th scope="col" class="px-3 py-3 bg-yellow-100 text-center">No</th>
                    <th scope="col" class="py-3 px-3 bg-yellow-100 text-center">Tanggal</th>
                    <th scope="col" class="px-3 py-3 bg-yellow-100 text-center">No Service</th>
                    <th scope="col" class="py-3 px-3 bg-yellow-100 text-center">Nama Customer</th>
                    <th scope="col" class="py-3 px-3 bg-yellow-100 text-center">Sparepart</th>
                    <th scope="col" class="py-3 px-3 bg-yellow-100 text-center">Harga Sparepart</th>
                    <th scope="col" class="py-3 px-3 bg-yellow-100 text-center">Diskon</th>
                    <th scope="col" class="py-3 px-3 bg-yellow-100 text-center">Subtotal Harga</th>
                    <th scope="col" class="py-3 px-3 bg-yellow-100 text-center">Biaya Service</th>
                    <th scope="col" class="py-3 px-3 bg-yellow-100 text-center">Total Bayar</th>
                    <th scope="col" class="py-3 px-3 bg-yellow-100 text-center">Action</th>
                </tr>
            </thead>
            <tbody id="tbody" class="text-center">
                @foreach ($pemasukan as $data)
                    <tr class="odd:bg-white even:bg-green-100 border text-center dark:bg-gray-800 dark:border-gray-700">

                        <td>{{ $loop->iteration }}</td>

                        <td>
                            {{ \Carbon\Carbon::parse($data->created_at)->isoFormat('ddd, DD MMM YYYY') }}
                        </td>

                        <td>
                            {{ $data->customer_service->no_service }}
                        </td>

                        <td>
                            {{ $data->customer_service->nama_customer }}
                        </td>

                        <td>
                            @forelse ($data->transaksi_service->sparepart_service ?? [] as $sparepart)
                                <p class="text-nowrap">
                                    {{ $sparepart->sparepart->nama_sparepart }}
                                    (x{{ $sparepart->jumlah }})
                                </p>
                            @empty
                                -
                            @endforelse
                        </td>

                        <td>
                            @forelse ($data->transaksi_service->sparepart_service ?? [] as $sparepart)
                                <p class="text-nowrap">Rp {{ number_format($sparepart->harga_jual_sparepart, 0, ',', '.') }}</p>
                            @empty
                                -
                            @endforelse
                        </td>

                        <td>
                            @forelse ($data->transaksi_service->sparepart_service ?? [] as $sparepart)
                                <p class="text-nowrap">Rp {{ number_format($sparepart->diskon, 0, ',', '.') }}</p>
                            @empty
                                -
                            @endforelse
                        </td>
                        <td>
                            @if ($data->transaksi_service->sparepart_service->count() > 0)
                                Rp
                                {{ number_format($data->transaksi_service->sparepart_service->sum('subtotal'), 0, ',', '.') }}
                            @else
                                -
                            @endif
                        </td>

                        <td>
                            Rp {{ number_format($data->transaksi_service?->biaya_service, 0, ',', '.') }}
                        </td>

                        <td>
                            Rp {{ number_format($data->customer_service?->total_dibayar, 0, ',', '.') }}
                        </td>
                        <td>
                            <div class="flex justify-center gap-2">
                                <a href="{{ route('nota.cetak.service', $data->customer_service->no_service) }}"
                                    class="font-medium px-2 py-1 border border-blue-600 rounded-md text-blue-600 dark:text-blue-500 hover:underline">
                                    Cetak
                                </a>
                                @if (Auth::user()->role == 'superadmin')
                                    <a href="{{ route('pemasukan_service.destroy', $data->id) }}" data-confirm-delete2="true"
                                        data-caption="Apakah anda yakin ingin menghapus data ini?">
                                        <button class="px-2 py-1 font-medium bg-red-600 text-white rounded-md">Hapus</button>
                                    </a>
                                @endif
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        <x-simple-datatables />
    </div>
</div>