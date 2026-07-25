<x-app-layout>
    <div class="container">
        <h1 class="text-yellow-400 font-black text-3xl mb-3">Tagihan</h1>

        <div class="flex justify-between">
            <div class="pb-4 dark:bg-gray-900">
                <label for="table-search" class="sr-only">Search</label>
                <div class="relative mt-1">
                    <form id="searchForm" method="GET" action="{{ route('tagihan.index') }}" class="">
                        <div
                            class="absolute inset-y-0 rtl:inset-r-0 start-0 flex items-center ps-3 pointer-events-none">
                            <svg class="w-4 h-4 text-gray-500 dark:text-gray-400" aria-hidden="true"
                                xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 20 20">
                                <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                    stroke-width="2" d="m19 19-4-4m0-7A7 7 0 1 1 1 8a7 7 0 0 1 14 0Z" />
                            </svg>
                        </div>
                        <input type="text" name="search" id="search" placeholder="Search for items"
                            class="block pt-2 ps-10 text-sm text-gray-900 border border-gray-300 rounded-lg w-80 bg-gray-50 focus:ring-blue-500 focus:border-blue-500"
                            value="{{ $search ?? '' }}" autofocus>
                    </form>
                </div>
            </div>
            <button data-modal-target="crud-modal" data-modal-toggle="crud-modal"
                class="block text-white bg-yellow-400 hover:bg-blue-800 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium h-max rounded-lg text-sm px-3 py-2 text-center dark:bg-yellow-400 dark:hover:bg-yellow-400 dark:focus:ring-blue-800"
                type="button">
                Filter Date
            </button>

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

                        <form method="GET" action="{{ route('tagihan.index') }}" class="p-4 md:p-5">
                            <div class="grid gap-4 mb-4 grid-cols-2">
                                <div class="col-span-2">
                                    <label for="start_date"
                                        class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">First
                                        Date:</label>
                                    <input type="date" name="start_date" id="start_date"
                                        class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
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
        </div>
        <div id="search-results" class="relative overflow-x-auto h-max shadow-md sm:rounded-lg" style="display: none;">
            <!-- Hasil pencarian akan ditampilkan di sini -->
        </div>
        <div class="relative overflow-x-auto h-max shadow-md sm:rounded-lg " id="hasil">
            <table class="w-full text-sm text-center  rtl:text-right  text-gray-500 dark:text-gray-400"
                id="default-table">
                <thead class="text-xs text-gray-700 uppercase bg-gray-200 dark:bg-gray-700 dark:text-gray-400">
                    <tr>
                        <th scope="col" class="px-6 py-3">No</th>
                        <th scope="col" class="px-6 py-3">Tanggal transaksi</th>
                        <th scope="col" class="px-6 py-3">Nama Pembeli</th>
                        <th scope="col" class="px-6 py-3">Produk</th>
                        <th scope="col" class="px-6 py-3">Warna</th>
                        <th scope="col" class="px-6 py-3">Harga Jual</th>
                        <th scope="col" class="px-6 py-3">Jumlah</th>
                        <th scope="col" class="px-6 py-3">Diskon</th>
                        <th scope="col" class="px-6 py-3">Total Dibayar</th>
                        <th scope="col" class="px-6 py-3">Metode Pembayaran</th>
                        <th scope="col" class="px-6 py-3">Sisa Tagihan</th>
                        <th scope="col" class="px-6 py-3">Tanggal Pelunasan</th>
                        <th scope="col" class="px-6 py-3">Status</th>
                        <th scope="col" class="px-6 py-3">Aksi</th>
                    </tr>
                </thead>
                <tbody id="tbody">
                    @if ($tagihan->isEmpty())
                    <tr>
                        <td colspan="8" class="text-center">Data Kosong</td>
                    </tr>
                    @else
                    @foreach ($tagihan as $item)
                    <tr class="bg-white border-b dark:bg-gray-800 dark:border-gray-700">
                        <td class="px-6 py-4">{{ $tagihan->firstItem() + $loop->index }}</td>
                        <td class="py-4 w-max">{{ $item->created_at}}</td>
                        <td class="px-6 py-4">{{ $item->transaksi_jual->pembeli->nama_pembeli }}</td>
                        <td class="px-6 py-4">{{ $item->transaksi_jual->product->nama }}</td>
                        <td class="px-6 py-4">{{ $item->transaksi_jual->product->warna }}</td>
                        <td class="px-6 py-4 text-nowrap">
                            Rp {{ number_format($item->transaksi_jual->product->harga_jual, 0, ',', '.') }}
                        </td>
                        <td class="px-6 py-4">{{ $item->transaksi_jual->jumlah }}</td>
                        <td class="px-6 py-4">{{ $item->transaksi_jual->diskon }}</td>
                        <td class="px-6 py-4 text-nowrap">
                            Rp {{ number_format($item->transaksi_jual->pembeli->total_dibayar, 0, ',', '.') }}
                        </td>
                        <td class="px-6 py-4">
                            {{ $item->transaksi_jual->metode_pembayaran }}
                        </td>
                        <td class="z py-4 w-max text-nowrap">Rp {{ number_format( $item->tagihan, 0, ',', '.')}}
                        </td>
                        <td class="z py-4 w-max">{{ $item->updated_at}}</td>


                        <td class="px-6 py-4 w-max">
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

                        <td class="px-6 py-4">
                            <div class="flex gap-2 mx-auto justify-center">
                                @if($item->status != 'lunas')
                                <button onclick="updateStatus('{{ $item->id }}')"
                                    class="font-medium px-2 py-1 border text-nowrap border-blue-600 rounded-md text-yellow-400 dark:text-blue-500 hover:underline">
                                    Update Lunas
                                </button>
                                @endif
                                <form action="{{ route('tagihan.destroy', $item->id) }}" method="POST"
                                    onsubmit="return confirm('Apakah Anda yakin untuk menghapus?')"
                                    style="display:inline-block;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                        class="px-2 py-1 bg-red-600 text-white rounded-md">Hapus</button>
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
                    Showing {{ $tagihan->firstItem() }} to {{ $tagihan->lastItem() }} of
                    {{ $tagihan->total() }} Entries
                </span>
                <ul class="inline-flex -space-x-px text-sm h-8">
                    <!-- Previous Button -->
                    @if ($tagihan->onFirstPage())
                    <li>
                        <span
                            class="flex items-center justify-center px-3 h-8 ms-0 leading-tight text-gray-500 bg-white border border-gray-300 rounded-s-lg dark:bg-gray-800 dark:border-gray-700 dark:text-gray-400 cursor-not-allowed">
                            Previous
                        </span>
                    </li>
                    @else
                    <li>
                        <a href="{{ $tagihan->previousPageUrl() }}"
                            class="flex items-center justify-center px-3 h-8 ms-0 leading-tight text-gray-500 bg-white border border-gray-300 rounded-s-lg hover:bg-gray-100 hover:text-gray-700 dark:bg-gray-800 dark:border-gray-700 dark:text-gray-400 dark:hover:bg-gray-700 dark:hover:text-white">
                            Previous
                        </a>
                    </li>
                    @endif

                    <!-- Page Numbers -->
                    @for ($i = 1; $i <= $tagihan->lastPage(); $i++)
                        <li>
                            <a href="{{ $tagihan->url($i) }}"
                                class="{{ $tagihan->currentPage() === $i ? 'z-10 flex items-center justify-center px-3 h-8 leading-tight text-yellow-400 border border-blue-300 bg-blue-50 hover:bg-blue-100 hover:text-yellow-400 dark:border-gray-700 dark:bg-gray-700 dark:text-white' : 'flex items-center justify-center px-3 h-8 leading-tight text-gray-500 bg-white border border-gray-300 hover:bg-gray-100 hover:text-gray-700 dark:bg-gray-800 dark:border-gray-700 dark:text-gray-400 dark:hover:bg-gray-700 dark:hover:text-white' }}">
                                {{ $i }}
                            </a>
                        </li>
                        @endfor

                        <!-- Next Button -->
                        @if ($tagihan->hasMorePages())
                        <li>
                            <a href="{{ $tagihan->nextPageUrl() }}"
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
    </div>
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
// Menambahkan nomor urut ke tabel transaksi
document.addEventListener("DOMContentLoaded", function() {
    const rows = document.querySelectorAll("#tbody tr");
    rows.forEach((row, tagihan) => {
        const idCell = row.querySelector(".auto-no");
        if (idCell) {
            idCell.textContent = tagihan + 1; // Menambahkan nomor urut dimulai dari 1
        }
    });
});




function updateStatus(tagihanId) {
    if (confirm('Apakah Anda yakin ingin mengupdate status menjadi Lunas?')) {
        $.ajax({
            url: `/tagihan/${tagihanId}`,
            type: 'PUT',
            data: {
                _token: '{{ csrf_token() }}',
                status: 'lunas'
            },
            success: function(response) {
                alert(response.message);
                location.reload();
            },
            error: function(xhr) {
                alert('Terjadi kesalahan: ' + xhr.responseText);
            }
        });
    }
}
</script>