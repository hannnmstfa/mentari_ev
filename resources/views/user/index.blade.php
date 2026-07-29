<x-app-layout>
    <section class=" ">
        <div class="flex justify-between mb-5">
            <h1 class=" text-yellow-400 font-black text-3xl  ">Kelola User </h1>
            <a href="{{ route('user.create') }}"
                class="text-gray-100 bg-yellow-400 rounded-md  font-semibold text-decoration-none px-2 h-max py-1">+
                Create</a>
        </div>

        <!-- Table -->
        <div class="relative sm:rounded-lg">
            <div id="loader">
                <x-loader/>
            </div>
            <table id="myTable" class="hidden w-full text-sm text-center rtl:text-right text-gray-500 dark:text-gray-400">
                <thead class="text-xs text-gray-700 uppercase bg-gray-200 dark:bg-gray-700 dark:text-gray-400">
                    <tr>

                        <th scope="col" class="px-6 py-3 bg-yellow-200 text-center">Nama</th>
                        <th scope="col" class="px-6 py-3 bg-yellow-200 text-center">Email</th>
                        <th scope="col" class="px-6 py-3 bg-yellow-200 text-center">Password</th>
                        <th scope="col" class="px-6 py-3 bg-yellow-200 text-center">role</th>

                        <th scope="col" class="px-2 py-3 bg-yellow-200 text-center">Action</th>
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
                                    class="font-medium px-2 py-1 border border-blue-600 rounded-md text-blue-600 dark:text-blue-500 hover:underline">Edit</a>
                                <a href="{{ route('user.destroy', $user->id) }}" data-confirm-delete2="true" data-caption="Apakah anda yakin ingin menghapus user <strong>{{ $user->name }}</strong>?">
                                    <button
                                    class="px-2 py-1 font-medium bg-red-600 text-white rounded-md">Hapus</button>
                                </a>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </section>
</x-app-layout>
<x-simple-datatables :paging="false"/>