<x-app-layout>
    <section class=" ">
        <h1 class=" text-blue-700 font-black text-3xl mb-3 ">Barang Masuk</h1>
        <div class="flex justify-between flex-wrap mb-3">
            <div class="pb-4 dark:bg-gray-900">
                <form id="searchForm" method="GET" action="{{ route('barang_masuk.index') }}">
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
                        <input type="text" autofocus name="search" id="table-search"
                            class="block pt-2 ps-10 text-sm text-gray-900 border border-gray-300 rounded-lg w-80 bg-gray-50 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                            placeholder="Search for items" value="{{ $search ?? '' }}">
                    </div>
                     <button data-modal-target="crud-modal" data-modal-toggle="crud-modal"
                        class="block mt-3 text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium h-max rounded-lg text-sm px-3 py-2 text-center dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800"
                        type="button">
                        Filter Date
                    </button>
                </form>
            </div>
<!-- Filter Date Modal -->
            <div id="crud-modal" tabindex="-1" aria-hidden="true"
                class="hidden overflow-y-auto overflow-x-hidden fixed top-0 right-0 left-0 z-50 justify-center items-center w-full md:inset-0 h-[calc(100%-1rem)] max-h-full">
                <div class="relative p-4 w-full max-w-md max-h-full">
                    <div class="relative bg-white rounded-lg shadow dark:bg-gray-700">
                        <div
                            class="flex items-center justify-between p-4 md:p-5 border-b rounded-t dark:border-gray-600">
                            <h3 class="text-lg font-semibold text-gray-900 dark:text-white">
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
                        <form method="GET" action="{{ route('barang_masuk.index') }}" class="p-6 md:p-5">
                            <div class="grid gap-4 mb-4 grid-cols-2">
                                <div class="col-span-2">
                                    <label for="start_date"
                                        class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">First
                                        Date:</label>
                                    <input type="date" id="start_date"
                                        class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                                        name="start_date" value="{{ $startDate }}">
                                </div>
                                <div class="col-span-2">
                                    <label for="end_date"
                                        class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">End
                                        Date:</label>
                                    <input type="date" name="end_date" id="end_date"
                                        class="bg-gray-50 border  border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-600"
                                        value="{{ $endDate }}">
                                </div>
                            </div>
                            <button type="submit"
                                class="text-white inline-flex items-center bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800">
                                Filter
                            </button>
                        </form>

                    </div>
                </div>
            </div>
            <a href=" {{route('barang_masuk.create')}}"
                class=" text-gray-100 bg-blue-700  rounded-md font-semibold text-decoration-none px-2 h-max mt-3 py-1">
                + Create
            </a>
        </div>
          <div class="mb-4">
            <span class="text-lg font-semibold text-gray-700 dark:text-gray-300">
                Total Jumlah Barang Masuk: {{ $totalJumlah}}
            </span>
        </div>
        <div class="mb-4">
            <span class="text-lg font-semibold text-gray-700 dark:text-gray-300">
                Total Bayar: Rp {{ number_format($totalBayar, 0, ',', '.')}}
            </span>
        </div>
        <div class="relative overflow-x-auto shadow-md sm:rounded-lg">
            <table class="w-full text-sm text-center rtl:text-right text-gray-500 dark:text-gray-400">
                <thead class="text-xs text-gray-700 uppercase bg-gray-200 dark:bg-gray-700 dark:text-gray-400">
                    <tr>
                        <th scope="col" class="px-6 py-3">No</th>
                        <th scope="col" class="px-6 py-3">Tanggal</th>
                        <th scope="col" class="px-6 py-3">Kode Barang</th>
                        <th scope="col" class="px-6 py-3">Nama</th>
                        <th scope="col" class="px-6 py-3">Warna</th>
                        <th scope="col" class="px-6 py-3">Gambar</th>
                        <th scope="col" class="px-6 py-3">Jumlah Brg</th>
                        <th scope="col" class="px-6 py-3">Harga Beli</th>
                        <th scope="col" class="px-6 py-3">Total Bayar</th>
                        <th scope="col" class="px-6 py-3">Action</th>
                    </tr>
                </thead>
                <tbody id="tbody" class="text-center">
                    @if ($barang_masuk->isEmpty())
                    <tr>
                        <td colspan="9" class="text-center">Data Kosong</td>
                    </tr>
                    @else
                    @foreach ($barang_masuk as $index => $item)
                    <tr class="bg-white border text-center dark:bg-gray-800 dark:border-gray-700">
                        <th scope="row"
                            class="auto-no px-6 py-4 font-medium text-gray-900 whitespace-nowrap dark:text-white">
                            {{ $barang_masuk->firstItem() + $index }}
                        </th>
                        <td class="px-6 py-4">  {{ \Carbon\Carbon::parse($item->updated_at)->isoFormat('dddd, DD MMMM YYYY') }}</td>
                        <td class="px-6 py-4">{{ $item->product->kode_barang }}</td>
                        <td class="px-6 py-4">{{ $item->product->nama }}</td>
                        <td class="px-6 py-4">{{ $item->product->warna }}</td>
                        <td class="px-6 py-4 text-center">
                             @if($item->product->gambar == null)
                            <p class="m-0">-</p>
                            @else
                            <img src="{{ asset('/storage/img/' . $item->product->gambar) }}" class="h-16" alt="barang masuk">
                            @endif
                        </td>
                        <td class="px-6 py-4 text-center">{{ $item->jumlah }}</td>
                        <td class="px-6 py-4 text-center">Rp {{ number_format($item->harga_beli, 0, ',', '.') }}</td>
                        <td class="px-6 py-4 text-center">Rp {{ number_format($item->total_bayar, 0, ',', '.') }}</td>
                        <td class="px-6 py-4">
                            <div class="flex gap-2">
                                <a href="{{ route('barang_masuk.edit', $item->id) }}"
                                    class="font-medium px-2 py-1 border border-blue-600 rounded-md text-blue-600 dark:text-blue-500 hover:underline">Edit</a>
                                <form action="{{ route('barang_masuk.destroy', $item->id) }}" method="post"
                                    onsubmit="return confirm('Apakah Anda yakin untuk menghapus?')">
                                    @csrf
                                    @method('DELETE')
                                    <button
                                        class="px-2 py-1 font-medium bg-red-600 text-white rounded-md">Hapus</button>
                                </form>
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
                <p class="text-sm text-gray-700 dark:text-gray-400">
                    Showing {{ $barang_masuk->firstItem() }} to {{ $barang_masuk->lastItem() }} of
                    {{ $barang_masuk->total() }} Entries
                </p>
                <ul class="inline-flex -space-x-px text-sm h-8">
                    <!-- Previous Button -->
                    @if ($barang_masuk->onFirstPage())
                    <li>
                        <span
                            class="flex items-center justify-center px-3 h-8 ms-0 leading-tight text-gray-500 bg-white border border-gray-300 rounded-s-lg dark:bg-gray-800 dark:border-gray-700 dark:text-gray-400 cursor-not-allowed">
                            Previous
                        </span>
                    </li>
                    @else
                    <li>
                        <a href="{{ $barang_masuk->previousPageUrl() }}"
                            class="flex items-center justify-center px-3 h-8 ms-0 leading-tight text-gray-500 bg-white border border-gray-300 rounded-s-lg hover:bg-gray-100 hover:text-gray-700 dark:bg-gray-800 dark:border-gray-700 dark:text-gray-400 dark:hover:bg-gray-700 dark:hover:text-white">
                            Previous
                        </a>
                    </li>
                    @endif

                    <!-- Page Numbers -->
                    @for ($i = 1; $i <= $barang_masuk->lastPage(); $i++)
                        <li>
                            <a href="{{ $barang_masuk->url($i) }}"
                                class="{{ $barang_masuk->currentPage() === $i ? 'z-10 flex items-center justify-center px-3 h-8 leading-tight text-blue-600 border border-blue-300 bg-blue-50 hover:bg-blue-100 hover:text-blue-700 dark:border-gray-700 dark:bg-gray-700 dark:text-white' : 'flex items-center justify-center px-3 h-8 leading-tight text-gray-500 bg-white border border-gray-300 hover:bg-gray-100 hover:text-gray-700 dark:bg-gray-800 dark:border-gray-700 dark:text-gray-400 dark:hover:bg-gray-700 dark:hover:text-white' }}">
                                {{ $i }}
                            </a>
                        </li>
                        @endfor

                        <!-- Next Button -->
                        @if ($barang_masuk->hasMorePages())
                        <li>
                            <a href="{{ $barang_masuk->nextPageUrl() }}"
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