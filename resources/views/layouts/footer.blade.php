<footer class=" bg-gradient-to-r from-blue-500 to-green-600   mt-12 z-30  w-full  sticky right-0 bottom-0">
    <div class="w-full px-4 py-2 flex justify-between items-center">
        <p class="text-xs text-white">Respon Time: <span class="italic">{{ $responTime }}ms</span></p>
        <p class="text-sm text-yellow-400 font-bold  dark:text-gray-400">© {{ date('Y') }} <a href="https://hanstd.com/" target="_blank"
                class="underline">{{ config('app.name') }}</a>. Hak cipta dilindungi.
        </p>
    </div>
</footer>