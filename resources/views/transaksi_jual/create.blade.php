<x-app-layout>
    <!-- Main modal -->
    <div id="crud-modal" tabindex="-1" aria-hidden="true"
        class="hidden overflow-y-auto overflow-x-hidden fixed top-0 right-0 left-0 z-50 justify-center items-center w-full md:inset-0 h-[calc(100%-1rem)] max-h-full bg-black bg-opacity-50">
        <div class="relative p-4 w-full max-w-7xl max-h-full">
            <!-- Modal content -->
            <div class="relative bg-white rounded-lg shadow dark:bg-gray-800">
                <!-- Modal header -->
                <div class="flex items-center justify-between p-4 md:p-5 border-b rounded-t dark:border-gray-700">
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white">
                        List Barang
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
                <div class="p-4 md:p-5 ">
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
                    <div class="overflow-y-auto">
                    <table
                        class="w-full overflow-y-auto text-sm text-left rtl:text-right text-gray-500 dark:text-gray-400 mt-4"
                        id="default-table">
                        <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400">
                            <tr>
                                <th scope="col" class="px-6 py-3">No</th>
                                <th scope="col" class="px-6 py-3">Nama</th>
                                <th scope="col" class="px-6 py-3">Warna</th>
                                <th scope="col" class="px-6 py-3">Stok</th>
                                <th scope="col" class="px-6 py-3">Harga Jual</th>
                                <th scope="col" class="px-6 py-3">Aksi</th>
                            </tr>
                        </thead>
                        <tbody id="transaksi-tbody">
                            @foreach ($products as $product)
                            <tr class="bg-white border-b dark:bg-gray-800 dark:border-gray-700">
                                <td class="px-6 py-4">{{ $product->kode_barang }}</td>
                                <td class="px-6 py-4">{{ $product->nama }}</td>
                                <td class="px-6 py-4">{{ $product->warna }}</td>
                                <td class="px-6 py-4">{{ $product->stok }}</td>
                                <td class="px-6 py-4">{{ $product->harga_jual }}</td>
                                <td class="px-6 py-4">
                                    <button type="button" data-modal-toggle="crud-modal"
                                        class="px-4 py-2 bg-yellow-400 rounded-md hover:bg-yellow-400 text-white"
                                        onclick="selectProduct('{{ $product->kode_barang }}', '{{ $product->nama }}', '{{ $product->warna }}', '{{ $product->stok }}', '{{ $product->harga_jual }}')">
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
    </div>

    <section class="h-max p-6 bg-white dark:bg-gray-900 rounded-lg shadow-md">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-yellow-400 font-black text-3xl">Tambahkan Transaksi Sepeda</h1>
            <a href="{{route('transaksi_jual.index')}}"
                class="text-gray-100 bg-yellow-400 rounded-md font-semibold px-4 py-2 hover:bg-blue-800">
                Back
            </a>
        </div>
        <hr class="border-blue-300 mb-6">
        <button data-modal-target="crud-modal" data-modal-toggle="crud-modal"
            class="block text-white bg-yellow-400 hover:bg-blue-800 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center dark:bg-yellow-400 dark:hover:bg-yellow-400 dark:focus:ring-blue-800 mb-6">
            List Barang
        </button>
        <section class="container my-4 flex flex-col gap-6 ">
            <form action="{{route('transaksi_jual.store')}}" onsubmit="disableSubmit(this)" method="post">
                @csrf
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    {{-- <div>
                        <label for="no_pembelian"
                            class="block mb-2 text-lg font-medium text-gray-900 dark:text-white">No Pembelian</label>
                        <input type="number" name="no_pembelian" oninput="checkNoPembelian(this)" required
                            class="bg-gray-50 border border-gray-300 text-gray-900 text-md font-medium rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white">
                    </div> --}}
                    <div>
                        <label for="nama_pembeli"
                            class="block mb-2 text-lg font-medium text-gray-900 dark:text-white">Nama Pembeli</label>
                        <input type="text" name="nama_pembeli" required
                            class="bg-gray-50 border border-gray-300 text-gray-900 text-md font-medium rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white">
                    </div>
                    <div>
                        <label for="alamat" class="block mb-2 text-lg font-medium text-gray-900 dark:text-white">Alamat
                            Pembeli</label>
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
                        <label for="tanggal_kirim"
                            class="block mb-2 text-lg font-medium text-gray-900 dark:text-white">Tanggal Kirim</label>
                        <input type="date" name="tanggal_kirim" required
                            class="bg-gray-50 border border-gray-300 text-gray-900 text-md font-medium rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white">
                    </div>
                    <div>
                        <label for="metode_pembayaran"
                            class="block mb-2 text-lg font-medium text-gray-900 dark:text-white">Metode
                            Pembayaran</label>
                        <select name="metode_pembayaran" id="status" required
                            class="bg-gray-50 border border-gray-300 text-gray-900 text-md font-medium rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white">
                            <option value="" disabled selected>Pilih status pembayaran</option>
                            <option value="tunai">tunai</option>
                            <option value="kredit">kredit</option>
                        </select>
                    </div>
                    <div>
                        <label for="status"
                            class="block mb-2 text-lg font-medium text-gray-900 dark:text-white">Status</label>
                        <select name="status" id="status" required
                            class="bg-gray-50 border border-gray-300 text-gray-900 text-md font-medium rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white">
                            <option value="" disabled selected>Pilih status pembayaran</option>
                            <option value="lunas">Lunas</option>
                            <option value="belum_lunas">Belum Lunas</option>
                        </select>
                    </div>
                </div>
                <section id="selected-products" class="mt-6">
                    <!-- Selected products will be displayed here -->
                </section>
                <!--  -->
                <div class="mt-6">
                    <label class="block mb-2 text-lg font-medium text-gray-900 dark:text-white">Total Harga Sebelum
                        Diskon</label>
                    <input type="number" name="subtotal" id="total_sebelum_diskon" disabled
                        class="bg-gray-50 border border-gray-300 text-gray-900 text-md font-medium rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white">
                </div>
                <!--  -->
                <div class="mt-6">
                    <label class="block mb-2 text-lg font-medium text-gray-900 dark:text-white">Total harga yang harus
                        dibayar</label>
                    <input type="number" id="total" disabled
                        class="bg-gray-50 border border-gray-300 text-gray-900 text-md font-medium rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white">
                </div>
                <div class="mt-6">
                    <label for="total_dibayar"
                        class="block mb-2 text-lg font-medium text-gray-900 dark:text-white">Total Dibayar</label>
                    <input type="number" name="total_dibayar" required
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
let selectedProducts = []; // Array untuk menyimpan produk yang dipilih

function closeModal() {
    document.getElementById('crud-modal').classList.add('hidden');
}

document.getElementById('search_modal').addEventListener('input', function() {
    const query = this.value;

    fetch(`/search_modal?query=${encodeURIComponent(query)}`)
        .then(response => response.json())
        .then(data => {
            const tbody = document.getElementById('transaksi-tbody');

            tbody.innerHTML = ''; // Kosongkan tabel sebelum menambahkan data baru

            if (data.reload) {
                fetch('/search_modal?query=default')
                    .then(res => res.json())
                    .then(defaultData => {
                        populateTable(defaultData, tbody);
                    })
                    .catch(error => console.error('Error fetching default data:', error));
            } else {
                if (data.length === 0) {
                    tbody.innerHTML = `
                        <tr>
                            <td colspan="6" class="text-center py-4">Tidak ada hasil ditemukan</td>
                        </tr>
                    `;
                } else {
                    populateTable(data, tbody);
                }
            }
        })
        .catch(error => console.error('Error:', error));
});

function populateTable(data, tbody) {
    data.forEach((item, index) => {
        tbody.innerHTML += /*html*/ `
            <tr class="bg-white border-b dark:bg-gray-800 dark:border-gray-700">
                <td class="px-6 py-4">${index + 1}</td>
                <td class="px-6 py-4">${item.nama}</td>
                <td class="px-6 py-4">${item.warna}</td>
                <td class="px-6 py-4">${item.stok}</td>
                <td class="px-6 py-4">${item.harga_jual}</td>
                <td class="px-6 py-4">
                    <button type="button" class="px-4 py-2 bg-yellow-400 rounded-md hover:bg-yellow-400 text-white"
                        onclick="selectProduct('${item.kode_barang}', '${item.nama}', '${item.warna}', '${item.stok}', '${item.harga_jual}')">
                        Pilih
                    </button>
                </td>
            </tr>
        `;
    });
}

function selectProduct(kode_barang, nama, warna, stok, harga_jual) {
    const existingProduct = selectedProducts.find(item => item.kode_barang === kode_barang);

    if (existingProduct) {
        alert("Produk ini sudah dipilih.");
        return;
    }

    let jumlah = prompt("Masukkan jumlah barang:");
    jumlah = parseInt(jumlah); // Pastikan nilai diubah menjadi integer

    if (isNaN(jumlah) || jumlah <= 0 || jumlah > parseInt(stok)) {
        alert("Jumlah tidak valid atau melebihi stok.");
        return;
    }

    let diskon = prompt("Masukkan diskon (nominal):") || 0;
    if (isNaN(diskon) || diskon < 0) {
        alert("Diskon tidak valid.");
        return;
    }
    diskon = parseFloat(diskon);
    let harga_sebelum_diskon = jumlah * harga_jual;
    let subtotal = ((jumlah * harga_jual) - diskon);

    selectedProducts.push({
        kode_barang,
        nama,
        warna,
        stok,
        jumlah,
        harga_jual,
        diskon,
        harga_sebelum_diskon, // Add this line
        subtotal
    });

    updateProductList();
    updateTotal();
}

function updateProductList() {
    const selectedProductsContainer = document.getElementById('selected-products');
    selectedProductsContainer.innerHTML = '';

    selectedProducts.forEach((transaksi_jual, index) => {
        const productRow = /*html*/ `
            <div class="flex justify-between items-center border p-4 my-2 rounded-lg bg-gray-50 dark:bg-gray-800">
                <input type="hidden" name="kode_barang[]" value="${transaksi_jual.kode_barang}"/>
                <input type="hidden" name="nama[]" value="${transaksi_jual.nama}"/>
                <input type="hidden" name="warna[]" value="${transaksi_jual.warna}"/>
                <input type="hidden" name="stok[]" value="${transaksi_jual.stok}"/>
                <input type="hidden" name="harga_jual[]" value="${transaksi_jual.harga_jual}" readonly />
                <div class="flex-1">
                    <span class="text-gray-700 dark:text-gray-300">${transaksi_jual.nama}</span>
                </div>
                <div class="flex-1">
                    <span class="text-gray-700 dark:text-gray-300">${transaksi_jual.warna}</span>
                </div>
                <div class="flex-1">
                    <span class="text-gray-700 dark:text-gray-300">${transaksi_jual.stok}</span>
                </div>
                <div class="flex-1">
                    <span class="text-gray-700 dark:text-gray-300">${transaksi_jual.harga_jual}</span>
                </div>
                <div class="flex-1">
                    <input type="number" name="jumlah[]" min="1" max="${transaksi_jual.stok}" value="${transaksi_jual.jumlah}" class="w-20 p-1 border rounded-lg"/>
                </div>
                <div class="flex-1">
                    <input type="number" name="diskon[]" value="${transaksi_jual.diskon}" class="w-20 p-1 border rounded-lg"/>
                </div>
                <div class="flex-1">
                    <span class="text-gray-700 dark:text-gray-300">${transaksi_jual.subtotal.toFixed(2)}</span>
                </div>
                <button type="button" class="text-red-500 hover:text-red-700" onclick="removeProduct(${index})">Hapus</button>
            </div>
        `;
        selectedProductsContainer.innerHTML += productRow;
    });
    document.querySelectorAll('input[name="jumlah[]"], input[name="diskon[]"]').forEach(input => {
        input.addEventListener('input', function() {
            const index = this.closest('.product-row').dataset.index;
            const jumlah = parseFloat(this.value) || 0;

            if (this.name === 'jumlah[]') {
                selectedProducts[index].jumlah = jumlah;
            } else {
                selectedProducts[index].diskon = parseFloat(this.value) || 0;
            }

            // Update subtotal
            selectedProducts[index].subtotal =
                (selectedProducts[index].harga_jual * selectedProducts[index].jumlah) -
                selectedProducts[index].diskon;

            updateTotal();
        });
    });
}



// Fungsi update total harga dan sesuaikan total dibayar jika status lunas
function updateTotal() {
    let totalSebelumDiskon = selectedProducts.reduce((sum, item) => sum + (item.harga_jual * item.jumlah), 0);
    let total = selectedProducts.reduce((sum, item) => sum + item.subtotal, 0);

    // Bulatkan ke 2 desimal
    document.getElementById('total_sebelum_diskon').value = totalSebelumDiskon.toFixed(2);
    document.getElementById('total').value = total.toFixed(2);

    // Update total_dibayar jika status lunas
    const status = document.querySelector('select[name="status"]').value;
    if (status === 'lunas') {
        document.getElementById('total_dibayar').value = total.toFixed(2);
    }
}

document.addEventListener('DOMContentLoaded', function() {
    function handleStatusChange() {
        const status = document.querySelector('select[name="status"]').value;
        const total = parseFloat(document.getElementById('total').value) || 0;
        const totalDibayar = document.getElementById('total_dibayar');

        if (status === 'lunas') {
            totalDibayar.value = total.toFixed(2);
            totalDibayar.readOnly = true;
        } else {
            totalDibayar.readOnly = false;
        }
    }

    // Event listener untuk perubahan status
    document.querySelector('select[name="status"]').addEventListener('change', handleStatusChange);

    // Panggil fungsi saat pertama kali load
    handleStatusChange();
});

function removeProduct(index) {
    selectedProducts.splice(index, 1);
    updateProductList();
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