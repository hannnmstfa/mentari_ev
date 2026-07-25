<x-app-layout>
    <div class="container mx-auto p-4">
        <h1 class="text-2xl font-bold mb-4">Transaksi Berhasil!</h1>
        <p class="mb-4">Transaksi Anda telah berhasil disimpan.</p>

        <!-- Tombol Cetak Nota -->
        <a href="{{ $notaUrl }}" target="_blank" class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-yellow-400">
            Cetak Nota
        </a>
    </div>
</x-app-layout>