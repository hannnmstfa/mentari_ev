<x-app-layout>
    <section class="h-max">

        <form action="{{route('pengeluaran.update', $pengeluaran->id)}}" method="post" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <div class="flex justify-between  items-center">

                <h1 class=" text-yellow-400 font-black text-3xl my-5 ">Edit Pengeluaran</h1>
                <a href="{{route('pengeluaran.index')}}"
                    class=" text-gray-100 bg-yellow-400  rounded-md font-semibold text-decoration-none px-2 h-max py-1">
                    Back</a>
            </div>
            <hr class="border-blue-300">
            <section class="container my-4 flex flex-col gap-3">
                <div>
                    <label for="default-input"
                        class="block mb-2 text-xl font-medium text-gray-900  dark:text-white">Deskripsi
                        Pengeluaran</label>
                    <textarea name="deskripsi_pengeluaran" placeholder="seperti barang rusak,hilang, gaji DLL.. "
                        class="bg-gray-50 border border-gray-300 text-gray-900 text-md font-medium rounded-lg focus:ring-gray-400 focus:border-gray-300 block w-full  dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white ">{{$pengeluaran->deskripsi_pengeluaran}}</textarea>
                </div>
                <div>
                    <label for="default-input"
                        class="block mb-2 text-xl font-medium text-gray-900  dark:text-white">Jumlah</label>
                    <input type="number" value="{{$pengeluaran->jumlah}}" name="jumlah" id="default-input"
                        class="bg-gray-50 border border-gray-300 text-gray-900 text-md font-medium rounded-lg focus:ring-gray-400 focus:border-gray-300 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white ">
                </div>
                <div>
                    <label for="default-input"
                        class="block mb-2 text-xl font-medium text-gray-900  dark:text-white">Nominal</label>
                    <input type="number" value="{{$pengeluaran->nominal}}" name="nominal" id="default-input"
                        class="bg-gray-50 border border-gray-300 text-gray-900 text-md font-medium rounded-lg focus:ring-gray-400 focus:border-gray-300 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white ">
                </div>
                

                <button type="submit" class="btn btn bg-yellow-400 text-zinc-200 py-2 rounded-lg hover:bg-blue-500 ">Simpan</button>

            </section>
        </form>
    </section>
</x-app-layout>