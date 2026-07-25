<x-app-layout>
    <section class="">

        <form action="{{route('user.update', $user->id)}}" method="post" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <div class="flex justify-between  items-center">

                <h1 class=" text-yellow-400 font-black text-3xl my-5 ">Edit user</h1>
                <a href="{{route('user.index')}}"
                    class=" text-gray-100 bg-yellow-400  rounded-md font-semibold text-decoration-none px-2 h-max py-1">
                    Back</a>
            </div>
            <hr class="border-blue-300">
            <section class="container my-4 flex flex-col gap-3">
                <div>
                    <label for="default-input"
                        class="block mb-2 text-xl font-medium text-gray-900  dark:text-white">Nama</label>
                    <input type="text" name="name" value="{{$user->name}}" id="default-input"
                        class="bg-gray-50 border border-gray-300 text-gray-900 text-md font-medium rounded-lg focus:ring-gray-400 focus:border-gray-300 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white ">
                </div>
                <div>
                    <label for="default-input"
                        class="block mb-2 text-xl font-medium text-gray-900  dark:text-white">Email</label>
                    <input type="text" name="email" value="{{$user->email}}" id="default-input"
                        class="bg-gray-50 border border-gray-300 text-gray-900 text-md font-medium rounded-lg focus:ring-gray-400 focus:border-gray-300 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white ">
                </div>

                <div class="relative">
                    <label for="password"
                        class="block mb-2 text-lg font-medium text-gray-900 dark:text-white">Password</label>
                    <div class="relative">
                        <input type="password" name="password" id="password" required
                            class="bg-gray-50 border border-gray-300 text-gray-900 text-md font-medium rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white">
                        <div class="absolute inset-y-0 right-3 flex items-center pl-3  cursor-pointer">
                            <svg id="hidePassword" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                stroke-width="1.5" stroke="currentColor" class="size-6">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M2.036 12.322a1.012 1.012 0 0 1 0-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178Z" />
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                            </svg>
                            <svg id="showPassword" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                stroke-width="1.5" stroke="currentColor" class="size-6 hidden">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M3.98 8.223A10.477 10.477 0 0 0 1.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.451 10.451 0 0 1 12 4.5c4.756 0 8.773 3.162 10.065 7.498a10.522 10.522 0 0 1-4.293 5.774M6.228 6.228 3 3m3.228 3.228 3.65 3.65m7.894 7.894L21 21m-3.228-3.228-3.65-3.65m0 0a3 3 0 1 0-4.243-4.243m4.242 4.242L9.88 9.88" />
                            </svg>
                        </div>
                    </div>
                </div>
                <div>
                    <label for="role" class="block mb-2 text-lg font-medium text-gray-900 dark:text-white">Pilih
                        Role</label>
                    <select name="role" id="role" required
                        class="bg-gray-50 border border-gray-300 text-gray-900 text-md font-medium rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white">
                        <option value="superadmin" {{$user->role=='superadmin'? 'selected':''}}>Super Admin</option>
                        <option value="admin" {{$user->role=='admin'? 'selected':''}}>Admin</option>
                    </select>
                </div>
                <button type="submit"
                    class=" btn rounded-md py-2 bg-gradient-to-r from-yellow-400 to-green-600 font-bold text-gray-100 hover:opacity-80">EDIT</button>
            </section>
        </form>
    </section>
    <!--  -->
    <script>
    const passwordInput = document.getElementById('password');
    const showPassword = document.getElementById('showPassword');
    const hidePassword = document.getElementById('hidePassword');

    function togglePassword() {
        if (passwordInput.type === 'password') {
            passwordInput.type = 'text';
            showPassword.classList.add('hidden');
            hidePassword.classList.remove('hidden');
        } else {
            passwordInput.type = 'password';
            showPassword.classList.remove('hidden');
            hidePassword.classList.add('hidden');
        }
    }

    showPassword.addEventListener('click', togglePassword);
    hidePassword.addEventListener('click', togglePassword);
    </script>
</x-app-layout>