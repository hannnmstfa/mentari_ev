<x-app-layout>
    <section class=" ">
        <div class="flex justify-between flex-wrap">
            <h1 class=" text-blue-700 font-black text-3xl  ">Product & Stok </h1>

            <!-- Search Form -->
            <div class="pb-4 dark:bg-gray-900">
                <form id="searchForm" method="GET" action="{{ route('stok.index') }}">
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
                </form>
            </div>
        </div>
        <div class="mb-4">
            <span class="text-lg font-semibold text-gray-700 dark:text-gray-300">
                Total Stok: {{ $totalStok }}
            </span>
        </div>
          <div class="mb-4">
            <span class="text-lg font-semibold text-gray-700 dark:text-gray-300">
                Total Harga Beli : Rp {{ number_format($totalNilai, 0, ',', '.') }}
            </span>
        </div>
        <!-- Table -->
        <div class="relative overflow-x-auto shadow-md sm:rounded-lg">
            <table class="w-full text-sm text-center rtl:text-right text-gray-500 dark:text-gray-400">
                <thead class="text-xs text-gray-700 uppercase bg-gray-200 dark:bg-gray-700 dark:text-gray-400">
                    <tr>
                        <th scope="col" class="px-6 py-3">No</th>
                        <th scope="col" class="px-6 py-3">Kode Barang</th>
                        <th scope="col" class="px-6 py-3">Nama</th>
                        <th scope="col" class="px-6 py-3">Warna</th>
                        <th scope="col" class="px-6 py-3">Gambar</th>
                        <th scope="col" class="px-6 py-3">Stok</th>
                        <th scope="col" class="px-6 py-3">Harga Beli</th>
                        <th scope="col" class="px-6 py-3">Harga Jual</th>
                        <th scope="col" class="px-2 py-3">Action</th>
                    </tr>
                </thead>
                <tbody id="tbody">
                    @if ($stok->isEmpty())
                    <tr>
                        <td colspan="8" class="text-center">Data Kosong</td>
                    </tr>
                    @endif
                    @foreach ($stok as $index => $item)
                    <tr class="bg-white border-b text-center dark:bg-gray-800 dark:border-gray-700">
                        <th scope="row" class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap dark:text-white">
                            {{ $stok->firstItem() + $index }}
                        </th>
                        <td class="px-6 py-4">{{ $item->kode_barang }}</td>
                        <td class="px-6 py-4">{{ $item->nama }}</td>
                        <td class="px-6 py-4">{{ $item->warna }}</td>
                        <td class="px-6 py-4">
                            @if($item->gambar == null)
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
                                <form action="{{ route('stok.destroy', $item->id) }}" method="post"
                                    onsubmit="return confirm('Apakah Anda yakin untuk menghapus?')">
                                    @csrf
                                    @method('DELETE')
                                    <button
                                        class=" px-2 py-1 font-medium bg-red-600 text-white rounded-md">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <!-- Pagination Section -->
        <div class="mt-4">

            <!-- Pagination -->
            <nav class="flex justify-between items-center pt-4" aria-label="Table navigation">
                <!-- Showing entries -->
                <span class="text-sm text-gray-700 dark:text-gray-400">
                    Showing {{ $stok->firstItem() }} to {{ $stok->lastItem() }} of {{ $stok->total() }} Entries
                </span>

                <ul class="inline-flex -space-x-px text-sm h-8">
                    <!-- Previous Button -->
                    @if ($stok->onFirstPage())
                    <li>
                        <span
                            class="flex items-center justify-center px-3 h-8 ms-0 leading-tight text-gray-500 bg-white border border-gray-300 rounded-s-lg dark:bg-gray-800 dark:border-gray-700 dark:text-gray-400 cursor-not-allowed">
                            Previous
                        </span>
                    </li>
                    @else
                    <li>
                        <a href="{{ $stok->previousPageUrl() }}"
                            class="flex items-center justify-center px-3 h-8 ms-0 leading-tight text-gray-500 bg-white border border-gray-300 rounded-s-lg hover:bg-gray-100 hover:text-gray-700 dark:bg-gray-800 dark:border-gray-700 dark:text-gray-400 dark:hover:bg-gray-700 dark:hover:text-white">
                            Previous
                        </a>
                    </li>
                    @endif

                    <!-- Page Numbers -->
                    @for ($i = 1; $i <= $stok->lastPage(); $i++)
                        <li>
                            <a href="{{ $stok->url($i) }}"
                                class="{{ $stok->currentPage() === $i ? 'z-10 flex items-center justify-center px-3 h-8 leading-tight text-blue-600 border border-blue-300 bg-blue-50 hover:bg-blue-100 hover:text-blue-700 dark:border-gray-700 dark:bg-gray-700 dark:text-white' : 'flex items-center justify-center px-3 h-8 leading-tight text-gray-500 bg-white border border-gray-300 hover:bg-gray-100 hover:text-gray-700 dark:bg-gray-800 dark:border-gray-700 dark:text-gray-400 dark:hover:bg-gray-700 dark:hover:text-white' }}">
                                {{ $i }}
                            </a>
                        </li>
                        @endfor

                        <!-- Next Button -->
                        @if ($stok->hasMorePages())
                        <li>
                            <a href="{{ $stok->nextPageUrl() }}"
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