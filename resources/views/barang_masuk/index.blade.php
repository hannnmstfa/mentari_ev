<x-app-layout>
    <div class="flex justify-between items-center">
        <h1 class=" text-yellow-400 font-black text-3xl mb-3 ">Barang Masuk</h1>
        <a href="{{ route('barang_masuk.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white font-semibold px-4 py-1 rounded-lg">+ Input</a>
    </div>
    <livewire:barang-masuk/>
</x-app-layout>