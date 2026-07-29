<x-app-layout>
    <!-- Main modal -->
    <div id="crud-modal" tabindex="-1" aria-hidden="true"
        class="hidden overflow-y-auto overflow-x-hidden fixed top-0 right-0 left-0 z-50 justify-center items-center w-full md:inset-0 h-[calc(100%-1rem)] max-h-full bg-black bg-opacity-50">
        <div class="relative p-4 w-full max-w-7xl max-h-full">
            <!-- Modal content -->
            <div class="relative bg-white rounded-lg shadow dark:bg-gray-700">
                <!-- Modal header -->
                <div class="flex items-center justify-between p-4 md:p-5 border-b rounded-t dark:border-gray-600">
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white">
                        List Sparepart
                    </h3>
                    <button type="button"
                        class="text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm w-8 h-8 ms-auto inline-flex justify-center items-center dark:hover:bg-gray-600 dark:hover:text-white"
                        data-modal-toggle="crud-modal">
                        <svg class="w-3 h-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none"
                            viewBox="0 0 14 14">
                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="m1 1 6 6m0 0 6 6M7 7l6-6M7 7l-6 6" />
                        </svg>
                        <span class="sr-only">Close modal</span>
                    </button>
                </div>
                <!-- Modal body -->
                <div class="p-4 md:p-5 overflow-x-auto">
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
                        <input type="text" autofocus id="search_modal"
                            class="block pt-2 ps-10 text-sm text-gray-900 border border-gray-300 rounded-lg w-80 bg-gray-50 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                            placeholder="Search for items">
                    </div>
                    <table class="w-full text-sm text-left  rtl:text-right text-gray-500 dark:text-gray-400 m t-4">
                        <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400">
                            <tr>
                                <th scope="col" class="px-6 py-3">No</th>
                                <th scope="col" class="px-6 py-3">Nama</th>
                                <th scope="col" class="px-6 py-3">Stok</th>
                                <th scope="col" class="px-6 py-3">Harga Jual</th>
                                <th scope="col" class="px-6 py-3">Aksi</th>
                            </tr>
                        </thead>
                        <tbody id="transaksi-tbody">
                            @foreach ($sparepart as $sparepart)
                            <tr class="bg-white border-b dark:bg-gray-800 dark:border-gray-700">
                                <td class="px-6 py-4">{{ $sparepart->kode_sparepart }}</td>
                                <td class="px-6 py-4">{{ $sparepart->nama_sparepart }}</td>
                                <td class="px-6 py-4">{{ $sparepart->stok_sparepart }}</td>
                                <td class="px-6 py-4">{{ $sparepart->harga_jual_sparepart }}</td>
                                <td class="px-6 py-4">
                                    <button type="button" data-modal-toggle="crud-modal"
                                        class="px-4 py-2 bg-yellow-400 rounded-md hover:bg-yellow-400 text-white"
                                        onclick="selectSparepart('{{ $sparepart->kode_sparepart }}', '{{ $sparepart->nama_sparepart }}', '{{ $sparepart->stok_sparepart }}', '{{ $sparepart->harga_jual_sparepart }}')">
                                        Pilih
                                    </button>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <section class="h-max p-6 bg-white dark:bg-gray-900 rounded-lg shadow-md">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-yellow-400 font-black text-3xl">Tambahkan Transaksi Service</h1>
            <!-- <a href="{{ route('transaksi_jual.index') }}"
                class="text-gray-100 bg-yellow-400 rounded-md font-semibold px-4 py-2 hover:bg-blue-800">
                Back
            </a> -->
        </div>
        <hr class="border-blue-300 mb-6">
        <button data-modal-target="crud-modal" data-modal-toggle="crud-modal"
            class="block text-white bg-yellow-400 hover:bg-blue-800 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center dark:bg-yellow-400 dark:hover:bg-yellow-400 dark:focus:ring-blue-800 mb-6">
            List Sparepart
        </button>

        <section class="container my-4 flex flex-col gap-6">
            <form action="{{ route('transaksi_service.store') }}" onsubmit="disableSubmit(this)" method="post" id="transaksi-form">
                @csrf
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="nama_customer"
                            class="block mb-2 text-lg font-medium text-gray-900 dark:text-white">Nama Customer</label>
                        <input type="text" name="nama_customer" required
                            class="bg-gray-50 border border-gray-300 text-gray-900 text-md font-medium rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white">
                    </div>
                    <div>
                        <label for="alamat"
                            class="block mb-2 text-lg font-medium text-gray-900 dark:text-white">Alamat</label>
                        <input type="text" name="alamat" required
                            class="bg-gray-50 border border-gray-300 text-gray-900 text-md font-medium rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white">
                    </div>
                    <div>
                        <label for="noHP" class="block mb-2 text-lg font-medium text-gray-900 dark:text-white">No
                            Handphone</label>
                        <input type="text" name="noHP" minlength="7" required
                            class="bg-gray-50 border border-gray-300 text-gray-900 text-md font-medium rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white">
                    </div>
                    <div>
                        <label for="keterangan"
                            class="block mb-2 text-lg font-medium text-gray-900 dark:text-white">Keterangan</label>
                        <input type="text" name="keterangan" required
                            class="bg-gray-50 border border-gray-300 text-gray-900 text-md font-medium rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white">
                    </div>
                    <div>
                        <label for="metode_pembayaran"
                            class="block mb-2 text-lg font-medium text-gray-900 dark:text-white">Metode
                            Pembayaran</label>
                        <input type="text" name="metode_pembayaran"
                            class="bg-gray-50 border border-gray-300 text-gray-900 text-md font-medium rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white">
                    </div>
                </div>

                <section id="selected-products" class="mt-6">
                    <!-- Selected spareparts will appear here -->
                </section>

                <div class="mt-6">
                    <label for="total" class="block mb-2 text-lg font-medium text-gray-900 dark:text-white">Biaya
                        Service</label>
                    <input type="number" name="biaya_service" required
                        class="bg-gray-50 border border-gray-300 text-gray-900 text-md font-medium rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white">
                </div>


                   <button type="submit"
                    class="mt-6 px-6 py-2 bg-yellow-400 text-white rounded-lg hover:bg-blue-800 flex items-center justify-center gap-2">
                    <span class="submit-text">Simpan</span>
                    <i class="fa-solid fa-spinner fa-spin hidden"></i>
                </button>
            </form>
        </section>
    </section>
</x-app-layout>




<script>
let selectedSpareparts = [];

// Fungsi untuk menangani perubahan jumlah
function handleJumlahChange(index, value) {
    const sparepart = selectedSpareparts[index];
    const newJumlah = parseInt(value) || 0;
    if (newJumlah < 1 || newJumlah > sparepart.stok_sparepart) {
        alert("Jumlah tidak valid");
        document.getElementsByName('jumlah[]')[index].value = sparepart.jumlah;
        return;
    }
    sparepart.jumlah = newJumlah;
    updateSubtotal(index);
}

// Fungsi untuk menangani perubahan diskon (diubah ke potongan tetap)
function handleDiskonChange(index, value) {
    const sparepart = selectedSpareparts[index];
    const newDiskon = parseFloat(value) || 0;
    const maxDiskon = sparepart.jumlah * sparepart.harga_jual;

    if (newDiskon < 0 || newDiskon > maxDiskon) {
        alert("Diskon tidak valid! Maksimal diskon Rp" + maxDiskon);
        document.getElementsByName('diskon[]')[index].value = sparepart.diskon;
        return;
    }

    sparepart.diskon = newDiskon;
    updateSubtotal(index);
}

// Fungsi untuk update subtotal per item (diubah ke potongan tetap)
function updateSubtotal(index) {
    const sparepart = selectedSpareparts[index];
    const subtotal = (sparepart.jumlah * sparepart.harga_jual) - sparepart.diskon;
    sparepart.subtotal = subtotal > 0 ? subtotal : 0;

    document.getElementById(`subtotal-${index}`).textContent = sparepart.subtotal.toFixed(2);
    document.getElementsByName('subtotal[]')[index].value = sparepart.subtotal.toFixed(2);
    updateTotal();
}


// Fungsi update total keseluruhan
function updateTotal() {
    const total = selectedSpareparts.reduce((sum, item) => sum + item.subtotal, 0);
    document.getElementById('total').value = total.toFixed(2);
}

// Bagian selectSparepart yang diubah (prompt diskon)
function selectSparepart(kode, nama, stok, harga) {
    const existing = selectedSpareparts.find(item => item.kode === kode);
    if (existing) {
        alert("Sparepart sudah dipilih!");
        return;
    }

    const jumlah = parseInt(prompt("Jumlah:"));
    if (isNaN(jumlah) || jumlah < 1 || jumlah > parseInt(stok)) {
        alert("Jumlah tidak valid!");
        return;
    }

    const hargaJual = parseFloat(harga);
    const maxDiskon = jumlah * hargaJual;
    const diskon = parseFloat(prompt("Diskon (Rp):") || 0);

    if (diskon < 0 || diskon > maxDiskon) {
        alert("Diskon tidak valid! Maksimal Rp" + maxDiskon);
        return;
    }

    const subtotal = (jumlah * hargaJual) - diskon;

    selectedSpareparts.push({
        kode,
        nama,
        stok: parseInt(stok),
        jumlah,
        harga_jual: hargaJual,
        diskon,
        subtotal
    });

    updateSparepartList();
    updateTotal();
}

function updateSparepartList() {
    const container = document.getElementById('selected-products');
    container.innerHTML = selectedSpareparts.map((sparepart, index) => `
        <div class="flex justify-between items-center border p-4 my-2 rounded-lg bg-gray-50 dark:bg-gray-800">
            <input type="hidden" name="kode_sparepart[]" value="${sparepart.kode}"/>
            <input type="hidden" name="nama_sparepart[]" value="${sparepart.nama}"/>
            <input type="hidden" name="stok_sparepart[]" value="${sparepart.stok}"/>
            <input type="hidden" name="harga_jual_sparepart[]" value="${sparepart.harga_jual}"/>
            <div class="flex-1">${sparepart.kode}</div>
            <div class="flex-1">${sparepart.nama}</div>
            <div class="flex-1">${sparepart.stok}</div>
            <div class="flex-1">
                <input type="number" name="jumlah[]" 
                    value="${sparepart.jumlah}" 
                    min="1" 
                    max="${sparepart.stok}"
                    class="w-20 p-1 border rounded-lg"
                    onchange="handleJumlahChange(${index}, this.value)">
            </div>
             <div class="flex-1">
                <input type="number" name="diskon[]" 
                    value="${sparepart.diskon}"
                    class="w-20 p-1 border rounded-lg"
                    min="0"
                    max="${sparepart.jumlah * sparepart.harga_jual}"
                    onchange="handleDiskonChange(${index}, this.value)">
            </div>
            <div class="flex-1" id="subtotal-${index}">
                ${sparepart.subtotal.toFixed(2)}
            </div>
            <button type="button" onclick="removeSparepart(${index})" class="text-red-500">Hapus</button>
        </div>
    `).join('');
}

function removeSparepart(index) {
    selectedSpareparts.splice(index, 1);
    updateSparepartList();
    updateTotal();
}
 function disableSubmit(form) {
        const button = form.querySelector('button[type=submit]');
        const spinner = button.querySelector('.fa-spinner');
        const text = button.querySelector('.submit-text');

        // Sembunyikan teks, tampilkan spinner
        text.classList.add('hidden');
        spinner.classList.remove('hidden');

        button.disabled = true;

        return true; // lanjutkan submit
    }
</script>