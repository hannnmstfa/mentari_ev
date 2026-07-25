<x-app-layout>


    <section class="h-max p-6 bg-white dark:bg-gray-900 rounded-lg shadow-md">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-yellow-400 font-black text-3xl">Tambahkan user</h1>
            <a href="{{route('user.index')}}"
                class="text-gray-100 bg-yellow-400 rounded-md font-semibold px-4 py-2 hover:bg-blue-800">
                Back
            </a>
        </div>
        <hr class="border-blue-300 mb-6">

        <section class="container my-4  gap-6">
            <form action="{{route('user.store')}}" onsubmit="disableSubmit(this)" method="post">
                @csrf
                <div class="">
                    <div>
                        <label for="name"
                            class="block mb-2 text-lg font-medium text-gray-900 dark:text-white">Nama</label>
                        <input type="text" name="name" required
                            class="bg-gray-50 border border-gray-300 text-gray-900 text-md font-medium rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white">
                    </div>
                    <div>
                        <label for="email"
                            class="block mb-2 text-lg font-medium text-gray-900 dark:text-white">Email</label>
                        <input type="email" name="email" required
                            class="bg-gray-50 border border-gray-300 text-gray-900 text-md font-medium rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white">
                    </div>
                    <div class="relative">
                        <label for="password"
                            class="block mb-2 text-lg font-medium text-gray-900 dark:text-white">Password</label>
                        <div class="relative">
                            <input type="password" name="password" id="password" required
                                class="bg-gray-50 border border-gray-300 text-gray-900 text-md font-medium rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white">
                            <div class="absolute inset-y-0 right-3 flex items-center pl-3  cursor-pointer">
                                <svg id="hidePassword" xmlns="http://www.w3.org/2000/svg" fill="none"
                                    viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M2.036 12.322a1.012 1.012 0 0 1 0-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178Z" />
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                                </svg>
                                <svg id="showPassword" xmlns="http://www.w3.org/2000/svg" fill="none"
                                    viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6 hidden">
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
                            <option value="" disabled selected>Pilih Role</option>
                            <option value="superadmin">Super Admin</option>
                            <option value="admin">Admin</option>
                        </select>
                    </div>
                   <button type="submit"
                    class="mt-6 px-6 py-2 bg-yellow-400 text-white rounded-lg hover:bg-blue-800 flex items-center justify-center gap-2">
                    <span class="submit-text">Simpan</span>
                    <i class="fa-solid fa-spinner fa-spin hidden"></i>
                </button>
                </div>
            </form>
        </section>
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
</x-app-layout>