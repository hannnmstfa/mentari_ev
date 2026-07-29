<x-app-layout>
    <section class="h-max">

        <form action="{{route('barang_masuk.store')}}" onsubmit="disableSubmit(this)"  method="post" enctype="multipart/form-data">
            @csrf
            <div class="flex justify-between  items-center">

                <h1 class=" text-yellow-400 font-black text-3xl my-5 ">Tambahkan Product</h1>
                <a href="{{route('barang_masuk.index')}}"
                    class=" text-gray-100 bg-yellow-400  rounded-md font-semibold text-decoration-none px-2 h-max py-1">
                    Back</a>
            </div>
            <hr class="border-blue-300">
            <section class="container my-4 flex flex-col gap-3">
                <div>
                    <label for="default-input"
                        class="block mb-2 text-xl font-medium text-gray-900  dark:text-white">Kode
                        Barang</label>
                    <input type="text" name="kode_barang" placeholder="Masukkan prefix kode barang, contoh: BK, TS"
                        id="default-input"
                        class="bg-gray-50 border border-gray-300 text-gray-900 text-md font-medium rounded-lg focus:ring-gray-400 focus:border-gray-300 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white ">
                </div>
                <div>
                    <label for="default-input"
                        class="block mb-2 text-xl font-medium text-gray-900  dark:text-white">Nama
                        Barang</label>
                    <input type="text" name="nama" id="default-input"
                        class="bg-gray-50 border border-gray-300 text-gray-900 text-md font-medium rounded-lg focus:ring-gray-400 focus:border-gray-300 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white ">
                </div>
                <div>
                    <label for="default-input"
                        class="block mb-2 text-xl font-medium  text-gray-900 dark:text-white">Warna
                        Barang</label>
                    <input type="text" id="default-input" name="warna"
                        class="bg-gray-50 border border-gray-300 text-gray-900 text-md font-medium rounded-lg focus:ring-gray-400 focus:border-gray-300 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white ">
                </div>

                <div class="flex items-center justify-center w-full">
                    <label for="dropzone-file"
                        class="flex flex-col items-center justify-center w-full h-64 border-2 border-gray-300 border-dashed rounded-lg cursor-pointer bg-gray-50 dark:hover:bg-gray-800 dark:bg-gray-700 hover:bg-gray-100 dark:border-gray-600 dark:hover:border-gray-500 ">
                        <div class="flex flex-col items-center justify-center pt-5 pb-6">
                            <svg class="w-8 h-8 mb-4 text-gray-500 dark:text-gray-400" aria-hidden="true"
                                xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 20 16">
                                <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                    stroke-width="2"
                                    d="M13 13h3a3 3 0 0 0 0-6h-.025A5.56 5.56 0 0 0 16 6.5 5.5 5.5 0 0 0 5.207 5.021C5.137 5.017 5.071 5 5 5a4 4 0 0 0 0 8h2.167M10 15V6m0 0L8 8m2-2 2 2" />
                            </svg>
                            <p class="mb-2 text-sm text-gray-500 dark:text-gray-400"><span class="font-semibold">Click
                                    to upload</span> or drag and drop</p>
                            <p class="text-xs text-gray-500 dark:text-gray-400 uppercase">jpg,jpeg,png,webp,svg
                            </p>
                        </div>
                        <input id="dropzone-file" name="gambar" type="file" accept="image/*" class="hidden" />
                    </label>
                </div>

                <div>
                    <label for="number-input"
                        class="block mb-2 text-xl font-medium text-gray-900  dark:text-white">jumlah
                        Barang:</label>
                    <input type="number" name="jumlah" id="jumlah_input" aria-describedby="helper-text-explanation"
                        class="bg-gray-50 border border-gray-300 text-gray-900 text-md font-medium rounded-lg focus:ring-gray-400 focus:border-gray-300 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white "
                        required />
                </div>

                <div class="mb-4">
                    <label for="number-input"
                        class="block mb-2 text-xl font-medium text-gray-900  dark:text-white">Harga Barang:</label>
                    <input type="number" name="harga_beli" id="harga_input" aria-describedby="helper-text-explanation"
                        class="bg-gray-50 border border-gray-300 text-gray-900 text-md font-medium rounded-lg focus:ring-gray-400 focus:border-gray-300 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white "
                        required />
                </div>
                <div class="mb-4">
                    <label for="number-input"
                        class="block mb-2 text-xl font-medium text-gray-900  dark:text-white">Total Harga:</label>
                    <input type="number" name="total_bayar" id="total_harga_input"
                        aria-describedby="helper-text-explanation"
                        class="bg-gray-50 border border-gray-300 text-gray-900 text-md font-medium rounded-lg focus:ring-gray-400 focus:border-gray-300 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white "
                        readonly />
                </div>
                <button type="submit"
                    class="mt-6 px-6 py-2 bg-yellow-400 text-white rounded-lg hover:bg-blue-800 flex items-center justify-center gap-2">
                    <span class="submit-text">Simpan</span>
                    <i class="fa-solid fa-spinner fa-spin hidden"></i>
                </button>

            </section>
        </form>
    </section>
</x-app-layout>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const jumlahInput = document.getElementById('jumlah_input');
        const hargaInput = document.getElementById('harga_input');
        const totalHargaInput = document.getElementById('total_harga_input');

        function hitungTotalHarga() {
            const jumlah = parseInt(jumlahInput.value) || 0;
            const hargaJual = parseInt(hargaInput.value) || 0;

            const totalHarga = jumlah * hargaJual;

            totalHargaInput.value = totalHarga;

        }
        jumlahInput.addEventListener('input', hitungTotalHarga);
        hargaInput.addEventListener('input', hitungTotalHarga);
    });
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