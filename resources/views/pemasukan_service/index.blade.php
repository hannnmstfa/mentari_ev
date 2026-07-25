<x-app-layout>
    <style>
    #my-popover::backdrop {
        background: rgba(8, 6, 0, 0.5);
    }
     #my-popover {
    z-index: 9999;
  }
    </style>
    <section class=" ">
        <h1 class="text-yellow-400 font-black text-3xl mb-3">Pemasukan Service</h1>
        @if (Auth::user()->role == 'superadmin')
        <button popovertarget="my-popover" class="trigger-btn bg-red-600 text-gray-100 my-2  rounded-md p-2"><i
                class="fa-solid fa-clock-rotate-left"></i>
            HistoryHapus
        </button>
        @endif
        <div id="my-popover" tabindex="1" popover style=""
            class="fixed top-0 right-0  min-w-[300px] max-w-full md:max-w-[75vw] p-3 bg-white border overflow-auto border-blue-600 shadow-lg rounded-md">
            <h2 class=" font-bold py-2 text-2xl">History Transaksi</h2>
            <form id="filterForm" action="{{ route('pemasukan_service.index')}}" method="post"
                class="flex flex-nowrap items-center gap-x-1 mb-3">
                @csrf
                <input type="month" name="bulan" value="{{$bulan}}" class="rounded-md border border-1 border-blue-500"
                    required>
                <button type="submit" class=" bg-yellow-400 text-white p-1 px-3 text-center rounded-md">Filter</button>
                <a href="{{ route('pemasukan_service.index') }}"
                    class="bg-green-600 text-white p-1 px-3 text-center rounded-md">Reset</a>
            </form>
            <table class=" w-full text-sm overflow-auto text-center rtl:text-right text-gray-500 dark:text-gray-400">
                <thead class="text-xs uppercase bg-gray-200 dark:bg-gray-700 dark:text-gray-400">
                    <tr>
                        <th scope="col" class="px-3 py-3">No</th>
                        <th scope="col" class="py-3 ">Tanggal</th>
                        <th scope="col" class="px-3 py-3">No Service</th>
                        <th scope="col" class="py-3 px-3">Nama Customer</th>
                        <th scope="col" class="py-3 px-3">Sparepart</th>
                        <th scope="col" class="py-3 px-3">Jumlah Sparepart</th>
                        <th scope="col" class="py-3 px-3">Harga Sparepart</th>
                        <th scope="col" class="py-3 px-3">Diskon</th>
                        <th scope="col" class="py-3 px-3">Subtotal Harga</th>
                        <th scope="col" class="py-3 px-3">Biaya Service</th>
                        <th scope="col" class="py-3 px-3">Total Bayar</th>

                    </tr>
                </thead>
                <tbody id="tbody" class="text-center">
                    @if ($history_transaksi->isEmpty())
                    <tr>
                        <td colspan="12" class="text-center">Data Kosong</td>
                    </tr>
                    @else
                    @foreach ($history_transaksi as $data)
                    <tr class="bg-white border text-center dark:bg-gray-800 dark:border-gray-700">
                        <th scope="row" class="auto-no font-medium text-gray-900 whitespace-nowrap dark:text-white">
                        </th>
                        <td class="py-4 text-nowrap">
                            {{ \Carbon\Carbon::parse($data->created_at)->isoFormat('dddd, DD MMMM YYYY') }}
                        </td>
                        <td class="py-4">{{ $data->customer_service->no_service }}</td>
                        <td class="py-4">{{ $data->customer_service->nama_customer }}</td>
                        <td class="py-4">
                            {{ optional($data->transaksi_service)->sparepart->nama_sparepart ?? '-' }}
                        </td>
                        <td class="py-4">
                            {{ optional($data->transaksi_service)->jumlah ?? '-' }}
                        </td>
                        <td class="py-4">
                            @if($data->transaksi_service && $data->transaksi_service->sparepart)
                            Rp
                            {{ number_format($data->transaksi_service->jumlah * $data->transaksi_service->sparepart->harga_jual_sparepart, 0, ',', '.') }}
                            @else
                            -
                            @endif
                        </td>
                        <td class="py-4">
                            Rp {{ number_format( optional($data->transaksi_service)->diskon, 0, ',', '.') ??  '-' }}
                        </td>
                        <td class="py-4">
                            Rp {{ number_format(optional($data->transaksi_service)->subtotal, 0, ',', '.') ?? '-' }}
                        </td>
                        <td class="py-4">
                            @if($data->transaksi_service && $data->transaksi_service->sparepart)
                            Rp
                            {{ number_format(optional($data->transaksi_service)->biaya_service, 0, ',', '.') ?? '-' }}
                            @else
                            Rp {{ number_format($data->customer_service->total_dibayar, 0, ',', '.') ?? '-' }}
                            @endif
                        </td>
                        <td class="py-4 text-nowrap">
                            Rp {{ number_format($data->customer_service->total_dibayar, 0, ',', '.') ?? '-' }}
                        </td>

                    </tr>
                    @endforeach
                    @endif
                </tbody>
            </table>
        </div>
        <div class="flex justify-between flex-wrap items-center">
            <!-- Search Input -->
            <div class="pb-4 dark:bg-gray-900">
                <form id="searchForm" method="GET" action="{{ route('pemasukan_service.index') }}">
                    <label for="table-search" class="sr-only">Search</label>
                    <div class="relative mt-1">
                        <div
                            class="absolute inset-y-0 rtl:inset-r-0 start-0 flex items-center ps-3 pointer-events-none">
                            <svg class="w-4 h-4 text-gray-500 dark:text-gray-400" aria-hidden="true"
                                xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 20 20">
                                <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                    stroke-width="2" d="m19 19-4-4m0-7A7 7 0 1 1 1 8a7 7 0 0 1 14 0Z" />
                            </svg>
                        </div>
                        <input type="text" name="search" id="table-search"
                            class="block pt-2 ps-10 text-sm text-gray-900 border border-gray-300 rounded-lg w-80 bg-gray-50 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                            placeholder="Search for items" value="{{ $search ?? '' }}">
                    </div>
                </form>
            </div>
            <button data-modal-target="crud-modal" data-modal-toggle="crud-modal"
                class="block h-max  text-white bg-yellow-400 hover:bg-blue-800 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-3 text-center dark:bg-yellow-400 dark:hover:bg-yellow-400 dark:focus:ring-blue-800"
                type="button">
                Filter Date
            </button>
        </div>
        <!-- Filter Date Modal -->
        <div id="crud-modal" tabindex="-1" aria-hidden="true"
            class="hidden overflow-y-auto overflow-x-hidden fixed top-0 right-0 left-0 z-50 justify-center items-center w-full md:inset-0 h-[calc(100%-1rem)] max-h-full">
            <div class="relative p-4 w-full max-w-md max-h-full">
                <div class="relative bg-white rounded-lg shadow dark:bg-gray-700">
                    <div class="flex items-center justify-between p-5 md:p-5 border-b rounded-t dark:border-gray-600">
                        <h3 class="text-lg  font-semibold text-gray-900 dark:text-white">
                            Filter Date
                        </h3>
                        <button type="button"
                            class="text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm w-8 h-8 ms-auto inline-flex justify-center items-center dark:hover:bg-gray-600 dark:hover:text-white"
                            data-modal-hide="crud-modal">
                            <svg class="w-3 h-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none"
                                viewBox="0 0 14 14">
                                <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                    stroke-width="2" d="m1 1 6 6m0 0 6 6M7 7l6-6M7 7l-6 6" />
                            </svg>
                            <span class="sr-only">Close modal</span>
                        </button>
                    </div>
                    <form method="GET" action="{{ route('pemasukan_service.index') }}" class="p-4 md:p-5">
                        <div class="grid gap-4 mb-4 grid-cols-2">
                            <div class="col-span-2">
                                <label for="start_date"
                                    class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">First
                                    Date:</label>
                                <input type="date" name="start_date" id="start_date"
                                    class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-600"
                                    value="{{ $startDate ?? '' }}">
                            </div>
                            <div class="col-span-2">
                                <label for="end_date"
                                    class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">End
                                    Date:</label>
                                <input type="date" name="end_date" id="end_date"
                                    class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-600"
                                    value="{{ $endDate ?? '' }}">
                            </div>
                        </div>
                        <button type="submit"
                            class="text-white inline-flex items-center bg-yellow-400 hover:bg-blue-800 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center dark:bg-yellow-400 dark:hover:bg-yellow-400 dark:focus:ring-blue-800">
                            Filter
                        </button>
                    </form>
                </div>
            </div>
        </div>
        <a href="{{ route('pemasukan_service.export', [
    'start_date' => request('start_date'),
    'end_date' => request('end_date'),
    'search' => request('search')
]) }}" class="text-gray-100 bg-green-600 rounded-md font-semibold text-decoration-none inline-block my-3 px-3 h-max py-2.5">
            <i class="fa-solid fa-file-spreadsheet mr-2 fa-lg"></i> Export Excel
        </a>
        <div class="relative overflow-x-auto shadow-md sm:rounded-lg">
            <table class="w-full text-sm text-center rtl:text-right text-gray-500 dark:text-gray-400">
                <thead class="text-xs text-gray-700 uppercase bg-gray-200 dark:bg-gray-700 dark:text-gray-400">
                    <tr>
                        <th scope="col" class="px-3 py-3">No</th>
                        <th scope="col" class="py-3 ">Tanggal</th>
                        <th scope="col" class="px-3 py-3">No Service</th>
                        <th scope="col" class="py-3 px-3">Nama Customer</th>
                        <th scope="col" class="py-3 px-3">Sparepart</th>
                        <th scope="col" class="py-3 px-3">Jumlah Sparepart</th>
                        <th scope="col" class="py-3 px-3">Harga Sparepart</th>
                        <th scope="col" class="py-3 px-3">Diskon</th>
                        <th scope="col" class="py-3 px-3">Subtotal Harga</th>
                        <th scope="col" class="py-3 px-3">Biaya Service</th>
                        <th scope="col" class="py-3 px-3">Total Bayar</th>
                        <th scope="col" class="py-3 px-3">Action</th>
                    </tr>
                </thead>
                <tbody id="tbody" class="text-center">
                    @if ($pemasukan->isEmpty())
                    <tr>
                        <td colspan="7" class="text-center">Data Kosong</td>
                    </tr>
                    @else
                    @foreach ($pemasukan as $data)
                    <tr class="bg-white border text-center dark:bg-gray-800 dark:border-gray-700">
                        <td class="px-3 py-4">{{ $pemasukan->firstItem() + $loop->index }}</td>
                        <td class="py-4 text-nowrap">
                            {{ \Carbon\Carbon::parse($data->created_at)->isoFormat('dddd, DD MMMM YYYY') }}
                        </td>
                        <td class="py-4">{{ $data->customer_service->no_service }}</td>
                        <td class="py-4">{{ $data->customer_service->nama_customer }}</td>
                        <td class="py-4">
                            {{ optional($data->transaksi_service)->sparepart->nama_sparepart ?? '-' }}
                        </td>
                        <td class="py-4">
                            {{ optional($data->transaksi_service)->jumlah ?? '-' }}
                        </td>
                        <td class="py-4">
                            @if($data->transaksi_service && $data->transaksi_service->sparepart)
                            Rp
                            {{ number_format($data->transaksi_service->jumlah * $data->transaksi_service->sparepart->harga_jual_sparepart, 0, ',', '.') }}
                            @else
                            -
                            @endif
                        </td>
                        <td class="py-4">
                            Rp {{ number_format( optional($data->transaksi_service)->diskon, 0, ',', '.') ??  '-' }}
                        </td>
                        <td class="py-4">
                            Rp {{ number_format(optional($data->transaksi_service)->subtotal, 0, ',', '.') ?? '-' }}
                        </td>
                        <td class="py-4">
                            @if($data->transaksi_service && $data->transaksi_service->sparepart)
                            Rp
                            {{ number_format(optional($data->transaksi_service)->biaya_service, 0, ',', '.') ?? '-' }}
                            @else
                            Rp {{ number_format($data->customer_service->total_dibayar, 0, ',', '.') ?? '-' }}
                            @endif
                        </td>
                        <td class="py-4 text-nowrap">
                            Rp {{ number_format($data->customer_service->total_dibayar, 0, ',', '.') ?? '-' }}
                        </td>
                        <td class="px-2 py-4 text-center">
                            <div class="flex justify-center gap-2">
                                <a href="{{ route('nota.cetak.service', $data->customer_service->no_service) }}"
                                    class="font-medium px-2 py-1 border border-blue-600 rounded-md text-yellow-400 dark:text-blue-500 hover:underline">
                                    Cetak
                                </a>
                                @if (Auth::user()->role == 'superadmin')
                                <form action="{{ route('pemasukan_service.destroy', $data->id) }}" method="post"
                                    onsubmit="return confirm('Apakah Anda yakin untuk menghapus?')">
                                    @csrf
                                    @method('DELETE')
                                    <button
                                        class="px-2 py-1 font-medium bg-red-600 text-white rounded-md">Hapus</button>
                                </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @endforeach
                    @endif
                </tbody>
            </table>
        </div>
        <div class="mt-4">
            <!-- Pagination -->
            <nav class="flex justify-between items-center pt-4" aria-label="Table navigation">
                <!-- Showing entries -->
                <span class="text-sm text-gray-700 dark:text-gray-400">
                    Showing {{ $pemasukan->firstItem() }} to {{ $pemasukan->lastItem() }} of {{ $pemasukan->total() }}
                    Entries
                </span>
                <ul class="inline-flex -space-x-px text-sm h-8">
                    <!-- Previous Button -->
                    @if ($pemasukan->onFirstPage())
                    <li>
                        <span
                            class="flex items-center justify-center px-3 h-8 ms-0 leading-tight text-gray-500 bg-white border border-gray-300 rounded-s-lg dark:bg-gray-800 dark:border-gray-700 dark:text-gray-400 cursor-not-allowed">
                            Previous
                        </span>
                    </li>
                    @else
                    <li>
                        <a href="{{ $pemasukan->previousPageUrl() }}"
                            class="flex items-center justify-center px-3 h-8 ms-0 leading-tight text-gray-500 bg-white border border-gray-300 rounded-s-lg hover:bg-gray-100 hover:text-gray-700 dark:bg-gray-800 dark:border-gray-700 dark:text-gray-400 dark:hover:bg-gray-700 dark:hover:text-white">
                            Previous
                        </a>
                    </li>
                    @endif

                    <!-- Page Numbers -->
                    @for ($i = 1; $i <= $pemasukan->lastPage(); $i++)
                        <li>
                            <a href="{{ $pemasukan->url($i) }}"
                                class="{{ $pemasukan->currentPage() === $i ? 'z-10 flex items-center justify-center px-3 h-8 leading-tight text-yellow-400 border border-blue-300 bg-blue-50 hover:bg-blue-100 hover:text-yellow-400 dark:border-gray-700 dark:bg-gray-700 dark:text-white' : 'flex items-center justify-center px-3 h-8 leading-tight text-gray-500 bg-white border border-gray-300 hover:bg-gray-100 hover:text-gray-700 dark:bg-gray-800 dark:border-gray-700 dark:text-gray-400 dark:hover:bg-gray-700 dark:hover:text-white' }}">
                                {{ $i }}
                            </a>
                        </li>
                        @endfor

                        <!-- Next Button -->
                        @if ($pemasukan->hasMorePages())
                        <li>
                            <a href="{{ $pemasukan->nextPageUrl() }}"
                                class="flex items-center justify-center px-3 h-8 leading-tight text-gray-500 bg-white border border-gray-300 rounded-e-lg hover:bg-gray-100 hover:text-gray-700 dark:bg-gray-800 dark:border-gray-700 dark:text-gray-400 dark:hover:bg-gray-700 dark:hover:text-white">
                                Next
                            </a>
                        </li>
                        @else
                        <li>
                            <span
                                class="flex items-center justify-center px-3 h-8 leading-tight text-gray-500 bg-white border border-gray-300 rounded-e-lg dark:bg-gray-800 dark:border-gray-700 dark:text-gray-400 cursor-not-allowed">
                                Next
                            </span>
                        </li>
                        @endif
                </ul>
            </nav>
        </div>
    </section>
</x-app-layout>

<script>
// Menambahkan nomor urut ke tabel transaksi
document.addEventListener("DOMContentLoaded", function() {
    const rows = document.querySelectorAll("#tbody tr");
    rows.forEach((row, index) => {
        const idCell = row.querySelector(".auto-no");
        if (idCell) {
            idCell.textContent = index + 1; // Menambahkan nomor urut dimulai dari 1
        }
    });
});
document.addEventListener("DOMContentLoaded", function() {
    const searchInput = document.getElementById("table-search");
    const searchForm = document.getElementById("searchForm");

    // Listen for changes in the search input
    searchInput.addEventListener("input", function() {
        if (searchInput.value.trim() === "") {
            // If the search input is empty, reload the page or submit the form
            searchForm.submit();
        }
    });

    // Set the cursor position to the end of the input value
    if (searchInput) {
        searchInput.addEventListener("focus", function() {
            const length = searchInput.value.length;
            searchInput.setSelectionRange(length, length);
        });
    }
});
</script>