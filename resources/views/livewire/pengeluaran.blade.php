<div>
    <style>
        #my-popover::backdrop {
            background: rgba(8, 6, 0, 0.5);
        }
    </style>
    <div class="flex justify-between items-center">
        <h1 class=" text-yellow-400 font-black text-3xl mb-3 ">Pengeluaran</h1>
        <div class="flex justify-end-items-center gap-2">
            @if (Auth::user()->role == 'superadmin')
                <button popovertarget="my-popover"
                    class="trigger-btn bg-red-600 hover:opacity-80 text-xs font-semibold text-gray-100 rounded-md p-2"><i
                        class="fa-solid fa-clock-rotate-left"></i> History
                    Hapus </button>
            @endif
            <a href=" {{route('pengeluaran.create')}}"
                class=" text-gray-100 bg-blue-600 text-xs font-semibold  rounded-md hover:opacity-80 text-decoration-none px-3 h-max py-2.5">
                + Create
            </a>
        </div>
    </div>
    <div id="my-popover" tabindex="1" popover
        class="fixed z-[9999] top-0 right-0 min-w-[300px] w-full md:max-w-screen-xl p-3 bg-white border overflow-auto border-blue-600 shadow-lg rounded-md">
        <h2 class=" font-bold py-2 text-2xl">History Pengeluaran Dihapus</h2>
        <table class="w-full text-sm text-center rtl:text-right text-gray-500 dark:text-gray-400">
            <thead class="text-xs text-gray-700 uppercase bg-gray-200 dark:bg-gray-700 dark:text-gray-400">
                <tr>
                    <th scope="col" class="px-6 py-3">No</th>
                    <th scope="col" class="px-6 py-3">Tanggal</th>
                    <th scope="col" class="px-6 py-3">Deskripsi Pengeluaran</th>
                    <th scope="col" class="px-6 py-3">Jumlah</th>
                    <th scope="col" class="px-6 py-3">Total Harga</th>
                    <th scope="col" class="px-6 py-3">Tgl Dihapus</th>
                </tr>
            </thead>
            <tbody id="tbody" class="text-center">
                @foreach ($history_hapus as $item)
                    <tr class="bg-white border-b text-center dark:bg-gray-800 dark:border-gray-700">
                        <td class="px-6 py-4">{{ $loop->iteration }}</td>
                        <td class="px-6 py-4">
                            {{ \Carbon\Carbon::parse($item->updated_at)->isoFormat('ddd, DD MMM YYYY') }}
                        </td>
                        <td class="px-6 py-4">{{ $item->deskripsi_pengeluaran }}</td>
                        <td class="px-6 py-4">{{ $item->jumlah }}</td>
                        <td class="px-6 py-4">Rp {{ number_format($item->nominal, 0, ',', '.') }}</td>
                        <td class="px-6 py-4 text-red-500 font-semibold">
                            {{ \Carbon\Carbon::parse($item->deleted_at)->isoFormat('ddd, DD MMM YYY') }}
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="flex flex-col md:flex-row justify-between items-start mb-3">
        <a href="{{ route('pengeluaran.export', [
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
            <a href="{{ route('pengeluaran.index') }}"
                class="{{ $start_date && $end_date ? '' : 'hidden' }} bg-yellow-400 text-white font-semibold py-1 px-3 rounded-lg hover:opacity-85">Hapus
                Filter</a>
        </form>
    </div>
    <div class="relative sm:rounded-lg">
        <x-loader />
        <table id="myTable" class="hidden w-full text-sm text-center rtl:text-right text-gray-500 dark:text-gray-400">
            <thead class="text-xs text-gray-700 uppercase bg-gray-200 dark:bg-gray-700 dark:text-gray-400">
                <tr>
                    <th scope="col" class="px-6 py-3 bg-yellow-100 text-center">No</th>
                    <th scope="col" class="px-6 py-3 bg-yellow-100 text-center">Tanggal</th>
                    <th scope="col" class="px-6 py-3 bg-yellow-100 text-center">Deskripsi Pengeluaran</th>
                    <th scope="col" class="px-6 py-3 bg-yellow-100 text-center">Jumlah</th>
                    <th scope="col" class="px-6 py-3 bg-yellow-100 text-center">Total Harga</th>
                    <th scope="col" class="px-6 py-3 bg-yellow-100 text-center">Action</th>
                </tr>
            </thead>
            <tbody id="tbody" class="text-center">
                @foreach ($pengeluaran as $item)
                    <tr class="odd:bg-white even:bg-green-100 border-b text-center dark:bg-gray-800 dark:border-gray-700">
                        <td class="px-6 py-4 text-center">{{ $loop->iteration }}</td>
                        <td class="px-6 py-4 text-center">
                            {{ \Carbon\Carbon::parse($item->updated_at)->isoFormat('ddd, DD MMM YYYY') }}
                        </td>
                        <td class="px-6 py-4 text-center">{{ $item->deskripsi_pengeluaran }}</td>
                        <td class="px-6 py-4 text-center">{{ $item->jumlah }}</td>
                        <td class="px-6 py-4 text-center">Rp {{ number_format($item->nominal, 0, ',', '.') }}</td>
                        <td class="px-6 py-4 text-center">
                            <div class="flex justify-center items-center gap-2">
                                <a href="{{ route('pengeluaran.edit', $item->id) }}"
                                    class="font-medium px-2 py-1 border border-blue-600 rounded-md text-blue-600 dark:text-blue-500 hover:underline">Edit</a>
                                <a href="{{ route('pengeluaran.destroy', $item->id) }}" data-confirm-delete2="true" data-caption="Apakah Anda yakin ingin menghapus pengeluaran ini?">
                                    <button class="px-2 py-1 font-medium bg-red-600 text-white rounded-md">Hapus</button>
                                </a>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        <x-simple-datatables />
    </div>
</div>