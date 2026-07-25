<x-app-layout>
    <section class="p-6">
        <div class="flex justify-between mb-4 items-center">
            <h1 class="text-yellow-400 font-black text-3xl">Transaksi Penjualan</h1>
            <div class="mb-1">
                <a href="{{ route('transaksi_jual.create') }}"
                    class="text-gray-100 bg-yellow-400 rounded-md  font-semibold text-nowrap text-decoration-none px-2 h-max py-1">+
                    Create</a>
            </div>
        </div>
        <!-- Search Input -->
        <div class="pb-4 dark:bg-gray-900">
            <form id="searchForm" method="GET" action="{{ route('transaksi_jual.index') }}">
                <label for="table-search" class="sr-only">Search</label>
                <div class="relative mt-1">
                    <div class="absolute inset-y-0 rtl:inset-r-0 start-0 flex items-center ps-3 pointer-events-none">
                        <svg class="w-4 h-4 text-gray-500 dark:text-gray-400" aria-hidden="true"
                            xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 20 20">
                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="m19 19-4-4m0-7A7 7 0 1 1 1 8a7 7 0 0 1 14 0Z" />
                        </svg>
                    </div>
                    <input type="text" autofocus name="search" id="search"
                        class="block pt-2 ps-10 text-sm text-gray-900 border border-gray-300 rounded-lg w-80 bg-gray-50 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                        placeholder="Search for items" value="{{ $search ?? '' }}">
                </div>
            </form>
        </div>
        <!-- Table -->
        <div class="relative overflow-x-auto shadow-md sm:rounded-lg">
            <table class="w-full text-sm text-center rtl:text-right text-gray-500 dark:text-gray-400">
                <thead class="text-xs text-gray-700 uppercase bg-gray-200 dark:bg-gray-700 dark:text-gray-400">
                    <tr>
                        <th scope="col" class="px-6 py-3">No</th>
                        <th scope="col" class="px-6 py-3">Nama Pembeli</th>
                        <th scope="col" class="px-6 py-3">Produk</th>
                        <th scope="col" class="px-6 py-3">Warna</th>
                        <th scope="col" class="px-6 py-3">Harga Jual</th>
                        <th scope="col" class="px-6 py-3">Jumlah</th>
                        <th scope="col" class="px-6 py-3">Total Harga</th>
                        <th scope="col" class="px-6 py-3">Diskon</th>
                        <th scope="col" class="px-6 py-3">Subtotal Bayar</th>
                        <th scope="col" class="px-6 py-3">Metode Pembayaran</th>
                        <th scope="col" class="px-6 py-3">Status</th>
                        <th scope="col" class="px-6 py-3">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($transaksi_jual as $index => $item)
                    <tr class="bg-white border-b text-center dark:bg-gray-800 dark:border-gray-700">
                        <td class="px-6 py-4">{{ $transaksi_jual->firstItem() + $index }}</td>
                        <td class="px-6 py-4 text-nowrap">{{ $item->pembeli->nama_pembeli }}</td>
                        <td class="px-6 py-4 text-nowrap">{{ $item->product->nama }}</td>
                        <td class="px-6 py-4">{{ $item->product->warna }}</td>
                        <td class="px-6 py-4 text-nowrap">Rp
                            {{ number_format($item->product->harga_jual, 0, ',', '.') }}
                        </td>
                        <td class="px-6 py-4">{{ $item->jumlah }}</td>
                        <td class="py-4">
                            @if($item->jumlah && $item->product->harga_jual)
                            Rp
                            {{ number_format($item->jumlah * $item->product->harga_jual, 0, ',', '.') }}
                            @else
                            -
                            @endif
                        </td>
                        <td class="px-6 py-4 text-nowrap">Rp {{number_format( $item->diskon, 0, ',', '.') }}</td>
                        <td class="px-6 py-4 text-nowrap">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
                        <td class="px-6 py-4">{{ $item->metode_pembayaran }}</td>
                        <td class="px-6 py-4 ">
                            <span
                                class=" {{ $item->status == 'lunas' ? 'bg-green-500 text-white px-2 py-1 rounded-full' : 'bg-red-500 text-white px-2 py-1 rounded-full' }}">
                                {{ $item->status }}
                            </span>
                        </td>
                        <td class="px-6 py-4">
                            <form action="{{ route('transaksi_jual.destroy', $item->id) }}" method="post"
                                onsubmit="return confirm('Apakah Anda yakin untuk menghapus?')">
                                @csrf
                                @method('DELETE')
                                <button class="px-2 py-1 font-medium bg-red-600 text-white rounded-md">Hapus</button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="10" class="text-center">Data Kosong</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-4">
            <!-- Pagination -->
            <nav class="flex justify-between items-center pt-4" aria-label="Table navigation">
                <!-- Showing entries -->
                <span class="text-sm text-gray-700 dark:text-gray-400">
                    Showing {{ $transaksi_jual->firstItem() }} to {{ $transaksi_jual->lastItem() }} of
                    {{ $transaksi_jual->total() }} Entries
                </span>
                <ul class="inline-flex -space-x-px text-sm h-8">
                    <!-- Previous Button -->
                    @if ($transaksi_jual->onFirstPage())
                    <li>
                        <span
                            class="flex items-center justify-center px-3 h-8 ms-0 leading-tight text-gray-500 bg-white border border-gray-300 rounded-s-lg dark:bg-gray-800 dark:border-gray-700 dark:text-gray-400 cursor-not-allowed">
                            Previous
                        </span>
                    </li>
                    @else
                    <li>
                        <a href="{{ $transaksi_jual->previousPageUrl() }}"
                            class="flex items-center justify-center px-3 h-8 ms-0 leading-tight text-gray-500 bg-white border border-gray-300 rounded-s-lg hover:bg-gray-100 hover:text-gray-700 dark:bg-gray-800 dark:border-gray-700 dark:text-gray-400 dark:hover:bg-gray-700 dark:hover:text-white">
                            Previous
                        </a>
                    </li>
                    @endif

                    <!-- Page Numbers -->
                    @for ($i = 1; $i <= $transaksi_jual->lastPage(); $i++)
                        <li>
                            <a href="{{ $transaksi_jual->url($i) }}"
                                class="{{ $transaksi_jual->currentPage() === $i ? 'z-10 flex items-center justify-center px-3 h-8 leading-tight text-yellow-400 border border-blue-300 bg-blue-50 hover:bg-blue-100 hover:text-yellow-400 dark:border-gray-700 dark:bg-gray-700 dark:text-white' : 'flex items-center justify-center px-3 h-8 leading-tight text-gray-500 bg-white border border-gray-300 hover:bg-gray-100 hover:text-gray-700 dark:bg-gray-800 dark:border-gray-700 dark:text-gray-400 dark:hover:bg-gray-700 dark:hover:text-white' }}">
                                {{ $i }}
                            </a>
                        </li>
                        @endfor

                        <!-- Next Button -->
                        @if ($transaksi_jual->hasMorePages())
                        <li>
                            <a href="{{ $transaksi_jual->nextPageUrl() }}"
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
    const searchInput = document.getElementById("search");
    const searchForm = document.getElementById("searchForm");

    // Listen for changes in the search input
    searchInput.addEventListener("input", function() {
        if (searchInput.value.trim() === "") {
            // If the search input is empty, reload the page or submit the form
            searchForm.submit();
        }
    });
});
</script>