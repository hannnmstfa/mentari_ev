<x-app-layout>
    <div class="">
        <h1 class="text-yellow-400 font-black text-3xl mb-3">Laporan Keuangan Kotor</h1>

        <!-- Date Filter Form -->
        <div class="flex justify-between flex-wrap">


            <form action="{{ route('laporan.index') }}" method="GET" class="mb-4">
                <div class="flex flex-wrap gap-4">
                    <div class="flex-1 min-w-[200px]">
                        <label for="start_date"
                            class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Start
                            Date:</label>
                        <input type="date" name="start_date"
                            class="bg-gray-50 w-full border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-600"
                            value="{{ request('start_date', date('Y-m-01')) }}">
                    </div>
                    <div class="flex-1 min-w-[200px]">
                        <label for="end_date" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">End
                            Date:</label>
                        <input type="date" name="end_date"
                            class="bg-gray-50 w-full border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-600"
                            value="{{ request('end_date', date('Y-m-t')) }}">
                    </div>
                    <div class="flex items-end">
                        <button type="submit"
                            class="btn btn-primary px-4 py-2 bg-yellow-400 text-white rounded-lg">Terapkan
                            Filter</button>
                    </div>
                </div>
            </form>
        </div>
        <div class="flex items-end gap-2 mb-4">

            <a href="{{ route('laporan.export', [
        'start_date' => request('start_date', date('Y-m-01')),
        'end_date' => request('end_date', date('Y-m-t'))
    ]) }}" class="btn btn-success px-4 py-2 bg-green-600 text-white rounded-lg">
                <i class="fa-solid fa-file-spreadsheet mr-2 fa-lg"></i> Export Excel
            </a>
        </div>
        <div class="relative overflow-x-auto shadow-md sm:rounded-lg">
            <table class="w-full text-sm text-center rtl:text-right text-gray-500 dark:text-gray-400">
                <thead class="text-xs uppercase bg-gray-200 dark:bg-gray-700 dark:text-gray-400">
                    <tr>
                        <th scope="col" class="px-3 py-3">No</th>
                        <th scope="col" class="py-3">Tanggal</th>
                        <th scope="col" class="py-3">Penjualan Sepeda</th>
                        <th scope="col" class="py-3">Penjualan Service & Sparepart</th>
                        <th scope="col" class="py-3">Pengeluaran</th>
                        <th scope="col" class="py-3">Pendapatan</th>

                    </tr>
                </thead>
                <tbody id="tbody" class="text-center">
                    @foreach ($reportData as $index => $row)

                    <tr class="bg-white border text-center dark:bg-gray-800 dark:border-gray-700">

                        <td class="px-2 py-4">{{ $loop->iteration }}</td>
                        <td class="px-2 py-4">{{ \Carbon\Carbon::parse($row['date'])->translatedFormat('d F Y') }}</td>
                        <td class="px-2 py-4">{{ number_format($row['pemasukan_sepeda'], 0, ',', '.') }}</td>
                        <td class="px-2 py-4">{{ number_format($row['pemasukan_service'], 0, ',', '.') }}</td>
                        <td class="px-2 py-4">{{ number_format($row['pengeluaran'], 0, ',', '.') }}</td>
                        <td class="px-2 py-4"
                            class=" fw-bold {{ $row['pendapatan'] < 0 ? 'text-danger' : 'text-success' }}">
                            {{ number_format($row['pendapatan'], 0, ',', '.') }}
                        </td>
                    </tr>
                    @endforeach
                    {{-- Baris Total --}}
                    @php
                    $totalPendapatan = $reportData->sum('pendapatan');
                    @endphp
                    <tr class="bg-gray-200">
                        <td colspan="5" class=" text-black text-right bg-gray-200  font-semibold py-4">Total
                            Pendapatan
                        </td>
                        <td
                            class="py-4 text-black font-semibold text-center {{ $totalPendapatan < 0 ? 'text-danger' : 'text-success' }}">
                            {{ number_format($totalPendapatan, 0, ',', '.') }}
                        </td>
                    </tr>
                    <!--  -->


                </tbody>
            </table>
        </div>


    </div>
</x-app-layout>