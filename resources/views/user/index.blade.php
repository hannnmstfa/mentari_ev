<x-app-layout>
    <section class=" ">
        <div class="flex justify-between mb-5">
            <h1 class=" text-yellow-400 font-black text-3xl  ">Kelola User </h1>

            <!-- Search Form -->
            <!-- <div class="pb-4 dark:bg-gray-900">
                <form method="GET" action="{{ route('stok.index') }}">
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
                        <input type="text" name="search" id="search"
                            class="block pt-2 ps-10 text-sm text-gray-900 border border-gray-300 rounded-lg w-80 bg-gray-50 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                            placeholder="Search for items" value="{{ $search ?? '' }}">
                    </div>
                </form>
            </div> -->
            <a href="{{ route('user.create') }}"
                class="text-gray-100 bg-yellow-400 rounded-md  font-semibold text-decoration-none px-2 h-max py-1">+
                Create</a>
        </div>

        <!-- Table -->
        <div class="relative overflow-x-auto shadow-md sm:rounded-lg">
            <table class="w-full text-sm text-center rtl:text-right text-gray-500 dark:text-gray-400">
                <thead class="text-xs text-gray-700 uppercase bg-gray-200 dark:bg-gray-700 dark:text-gray-400">
                    <tr>

                        <th scope="col" class="px-6 py-3">Nama</th>
                        <th scope="col" class="px-6 py-3">Email</th>
                        <th scope="col" class="px-6 py-3">Password</th>
                        <th scope="col" class="px-6 py-3">role</th>

                        <th scope="col" class="px-2 py-3">Action</th>
                    </tr>
                </thead>
                <tbody id="tbody">
                    @if ($user->isEmpty())
                    <tr>
                        <td colspan="8" class="text-center">Data Kosong</td>
                    </tr>
                    @endif
                    @foreach ($user as $user )
                    <tr class="bg-white border-b text-center dark:bg-gray-800 dark:border-gray-700">

                        <td class="px-6 py-4">{{ $user->name }}</td>
                        <td class="px-6 py-4">{{ $user->email }}</td>
                        <td class="px-6 py-4">{{ $user->password_show }}</td>
                        <td class="px-6 py-4">{{ $user->role }}</td>

                        <td class="px-2 py-4 ">
                            <div class="flex gap-2 mx-auto justify-center">
                                <a href="{{ route('user.edit', $user->id) }}"
                                    class="font-medium px-2 py-1 border border-blue-600 rounded-md text-yellow-400 dark:text-blue-500 hover:underline">Edit</a>
                                <form action="{{ route('user.destroy', $user->id) }}" method="post">
                                    @csrf
                                    @method('DELETE')
                                    <button
                                        class="px-2 py-1 font-medium bg-red-600 text-white rounded-md">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </section>
</x-app-layout>