<x-app-layout>
    <div class="container mx-auto p-4">
        <h1 class="text-2xl font-bold mb-4 text-yellow-400">Dashboard</h1>

        <!-- Total Summary -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-8">
            <div class="bg-white flex justify-between  items-center p-4 rounded shadow">
                <div>
                    <p class="text-gray-500">Total Sepeda</p>
                    <p class="text-xl font-bold">{{ $stok }}</p>
                </div>
                <div class="w-11 h-11 bg-blue-400 bg-opacity-35 rounded-full">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2"
                        stroke="currentColor" class="m-2 text-yellow-400">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M2.25 13.5h3.86a2.25 2.25 0 0 1 2.012 1.244l.256.512a2.25 2.25 0 0 0 2.013 1.244h3.218a2.25 2.25 0 0 0 2.013-1.244l.256-.512a2.25 2.25 0 0 1 2.013-1.244h3.859m-19.5.338V18a2.25 2.25 0 0 0 2.25 2.25h15A2.25 2.25 0 0 0 21.75 18v-4.162c0-.224-.034-.447-.1-.661L19.24 5.338a2.25 2.25 0 0 0-2.15-1.588H6.911a2.25 2.25 0 0 0-2.15 1.588L2.35 13.177a2.25 2.25 0 0 0-.1.661Z" />
                    </svg>
                </div>
            </div>
            <div class="bg-white flex justify-between items-center p-4 rounded shadow">
                <div>

                    <p class="text-gray-500">Total Sepeda Masuk</p>
                    <p class="text-xl font-bold">{{ $barang_masuk }}</p>
                </div>
                <div class="w-11 h-11 bg-emerald-400 bg-opacity-35 rounded-full">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2"
                        stroke="currentColor" class="m-2 text-green-600">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M9 3.75H6.912a2.25 2.25 0 0 0-2.15 1.588L2.35 13.177a2.25 2.25 0 0 0-.1.661V18a2.25 2.25 0 0 0 2.25 2.25h15A2.25 2.25 0 0 0 21.75 18v-4.162c0-.224-.034-.447-.1-.661L19.24 5.338a2.25 2.25 0 0 0-2.15-1.588H15M2.25 13.5h3.86a2.25 2.25 0 0 1 2.012 1.244l.256.512a2.25 2.25 0 0 0 2.013 1.244h3.218a2.25 2.25 0 0 0 2.013-1.244l.256-.512a2.25 2.25 0 0 1 2.013-1.244h3.859M12 3v8.25m0 0-3-3m3 3 3-3" />
                    </svg>
                </div>
            </div>
            <div class="bg-white flex justify-between items-center p-4 rounded shadow">
                <div>
                    <p class="text-gray-500">Total Sparepart</p>
                    <p class="text-xl font-bold">{{ $stok_sparepart }}</p>
                </div>
                <div class="w-11 h-11  bg-red-400 bg-opacity-35  rounded-full">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.6"
                        stroke="currentColor" class="m-2 text-red-500">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M11.42 15.17 17.25 21A2.652 2.652 0 0 0 21 17.25l-5.877-5.877M11.42 15.17l2.496-3.03c.317-.384.74-.626 1.208-.766M11.42 15.17l-4.655 5.653a2.548 2.548 0 1 1-3.586-3.586l6.837-5.63m5.108-.233c.55-.164 1.163-.188 1.743-.14a4.5 4.5 0 0 0 4.486-6.336l-3.276 3.277a3.004 3.004 0 0 1-2.25-2.25l3.276-3.276a4.5 4.5 0 0 0-6.336 4.486c.091 1.076-.071 2.264-.904 2.95l-.102.085m-1.745 1.437L5.909 7.5H4.5L2.25 3.75l1.5-1.5L7.5 4.5v1.409l4.26 4.26m-1.745 1.437 1.745-1.437m6.615 8.206L15.75 15.75M4.867 19.125h.008v.008h-.008v-.008Z" />
                    </svg>

                </div>
            </div>
            <div class="bg-white flex justify-between items-center p-4 rounded shadow">
                <div>

                    <p class="text-gray-500">Total Sparepart Masuk</p>
                    <p class="text-xl font-bold">{{ $barang_masuk_sparepart }}</p>
                </div>
                <div class="w-11 h-11 bg-yellow-400 bg-opacity-35 rounded-full">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.7"
                        stroke="currentColor" class="m-2 text-yellow-500">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M21.75 6.75a4.5 4.5 0 0 1-4.884 4.484c-1.076-.091-2.264.071-2.95.904l-7.152 8.684a2.548 2.548 0 1 1-3.586-3.586l8.684-7.152c.833-.686.995-1.874.904-2.95a4.5 4.5 0 0 1 6.336-4.486l-3.276 3.276a3.004 3.004 0 0 0 2.25 2.25l3.276-3.276c.256.565.398 1.192.398 1.852Z" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4.867 19.125h.008v.008h-.008v-.008Z" />
                    </svg>
                </div>
            </div>
        </div>

        <!-- Filter Tanggal -->
        <div class="container mx-auto ">
            <h1 class=" font-bold text-2xl text-yellow-400 mb-4">Jumlah Transaksi </h1>
            <form method="GET" class="mb-6  flex flex-wrap gap-3 items-end">
                <div class="w-full sm:w-max">
                    <label class="block text-sm font-medium mb-1">Mulai</label>
                    <input type="date" name="start_date" value="{{ $filterStart }}"
                        class="py-2.5 sm:py-3 px-4 block w-full sm:w-max border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:opacity-50 disabled:pointer-events-none dark:bg-neutral-900 dark:border-neutral-700 dark:text-neutral-400 dark:placeholder-neutral-500 dark:focus:ring-neutral-600 ">
                </div>
                <div class="w-full sm:w-max">
                    <label class="block text-sm font-medium mb-1">Selesai</label>
                    <input type="date" name="end_date" value="{{ $filterEnd }}"
                        class="py-2.5 sm:py-3 px-4 block w-full sm:w-max border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:opacity-50 disabled:pointer-events-none dark:bg-neutral-900 dark:border-neutral-700 dark:text-neutral-400 dark:placeholder-neutral-500 dark:focus:ring-neutral-600 ">
                </div>
                <button type="submit" class="bg-green-500 text-white px-4 py-2 rounded hover:bg-green-600">
                    Filter
                </button>
            </form>

            <!-- Chart -->
            <div class="flex flex-col justify-center items-center">
                <div id="hs-doughnut-chart"></div>
                <div class="transaction-counts mt-3"></div> <!-- Placeholder for transaction counts -->
            </div>

            <div id="chart-data" data="{{ json_encode($chartData) }}" style="display: none;"></div>
        </div>
    </div>
</x-app-layout>
{{-- <script src="./node_modules/apexcharts/dist/apexcharts.min.js"></script>
<script src="./node_modules/preline/dist/helper-apexcharts.js"></script> --}}