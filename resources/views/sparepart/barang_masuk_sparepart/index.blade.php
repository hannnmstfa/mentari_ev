<x-app-layout>
    <section class=" ">
        <h1 class=" text-yellow-400 font-black text-3xl mb-3 ">Sparepart Masuk</h1>
        <div class="flex justify-between flex-wrap mb-2">


            <div class="pb-4 dark:bg-gray-900">
                <form id="searchForm" method="GET" action="{{ route('barang_masuk_sparepart.index') }}">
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

            <a href=" {{route('barang_masuk_sparepart.create')}}"
                class=" text-gray-100 bg-yellow-400  rounded-md font-semibold text-decoration-none px-2 h-max py-1">
                + Create
            </a>
        </div>
          <div class="mb-4">
            <span class="text-lg font-semibold text-gray-700 dark:text-gray-300">
                Total Jumlah Sparepart Masuk: {{ $totalJumlah}}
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
                        <th scope="col" class="px-6 py-3">Kode Sparepart</th>
                        <th scope="col" class="px-6 py-3">Nama Sparepart</th>
                        <th scope="col" class="px-6 py-3">Gambar Sparepart</th>
                        <th scope="col" class="px-6 py-3">Jumlah Sparepart</th>
                        <th scope="col" class="px-6 py-3">Harga Beli</th>
                        <th scope="col" class="px-6 py-3">Total Bayar</th>
                        <th scope="col" class="px-6 py-3">Action</th>
                    </tr>
                </thead>
                <tbody id="tbody" class="text-center">
                    @if ($barang_masuk_sparepart->isEmpty())
                    <tr>
                        <td colspan="8" class="text-center">Data Kosong</td>
                    </tr>
                    @else
                    @foreach ($barang_masuk_sparepart as $index => $item)
                    <tr class="bg-white border-b text-center dark:bg-gray-800 dark:border-gray-700">
                        <td class="px-6 py-4">{{ $barang_masuk_sparepart->firstItem() + $index }}</td>
                        <td class="px-6 py-4">  {{ \Carbon\Carbon::parse($item->updated_at)->isoFormat('dddd, DD MMMM YYYY') }}</td>
                        <td class="px-6 py-4">{{ $item->sparepart->kode_sparepart }}</td>
                        <td class="px-6 py-4">{{ $item->sparepart->nama_sparepart }}</td>
                        <td class="px-6 py-4 text-center">
                            @if($item->gambar_sparepart == null)
                            <p class="m-0">-</p>
                            @else
                            <img src="{{ asset('/storage/img/' . $item->gambar_sparepart) }}" class="h-16" alt="sparepart">
                            @endif
                        </td>
                        <td class="px-6 py-4 text-center">{{ $item->jumlah }}</td>
                        <td class="px-6 py-4 text-center">Rp {{ number_format($item->harga_beli, 0, ',', '.') }}</td>
                        <td class="px-6 py-4 text-center">Rp {{ number_format($item->total_bayar, 0, ',', '.') }}</td>
                        <td class="px-6 py-4">
                            <div class="flex gap-2">
                                <a href="{{ route('barang_masuk_sparepart.edit', $item->id) }}"
                                    class="font-medium px-2 py-1 border border-blue-600 rounded-md text-yellow-400 dark:text-blue-500 hover:underline">Edit</a>
                                <form action="{{ route('barang_masuk_sparepart.destroy', $item->id) }}" method="post"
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
                <span class="text-sm text-gray-700 dark:text-gray-400">
                    Showing {{ $barang_masuk_sparepart->firstItem() }} to {{ $barang_masuk_sparepart->lastItem() }} of
                    {{ $barang_masuk_sparepart->total() }} Entries
                </span>
                <ul class="inline-flex -space-x-px text-sm h-8">
                    <!-- Previous Button -->
                    @if ($barang_masuk_sparepart->onFirstPage())
                    <li>
                        <span
                            class="flex items-center justify-center px-3 h-8 ms-0 leading-tight text-gray-500 bg-white border border-gray-300 rounded-s-lg dark:bg-gray-800 dark:border-gray-700 dark:text-gray-400 cursor-not-allowed">
                            Previous
                        </span>
                    </li>
                    @else
                    <li>
                        <a href="{{ $barang_masuk_sparepart->previousPageUrl() }}"
                            class="flex items-center justify-center px-3 h-8 ms-0 leading-tight text-gray-500 bg-white border border-gray-300 rounded-s-lg hover:bg-gray-100 hover:text-gray-700 dark:bg-gray-800 dark:border-gray-700 dark:text-gray-400 dark:hover:bg-gray-700 dark:hover:text-white">
                            Previous
                        </a>
                    </li>
                    @endif

                    <!-- Page Numbers -->
                    @for ($i = 1; $i <= $barang_masuk_sparepart->lastPage(); $i++)
                        <li>
                            <a href="{{ $barang_masuk_sparepart->url($i) }}"
                                class="{{ $barang_masuk_sparepart->currentPage() === $i ? 'z-10 flex items-center justify-center px-3 h-8 leading-tight text-yellow-400 border border-blue-300 bg-blue-50 hover:bg-blue-100 hover:text-yellow-400 dark:border-gray-700 dark:bg-gray-700 dark:text-white' : 'flex items-center justify-center px-3 h-8 leading-tight text-gray-500 bg-white border border-gray-300 hover:bg-gray-100 hover:text-gray-700 dark:bg-gray-800 dark:border-gray-700 dark:text-gray-400 dark:hover:bg-gray-700 dark:hover:text-white' }}">
                                {{ $i }}
                            </a>
                        </li>
                        @endfor

                        <!-- Next Button -->
                        @if ($barang_masuk_sparepart->hasMorePages())
                        <li>
                            <a href="{{ $barang_masuk_sparepart->nextPageUrl() }}"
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