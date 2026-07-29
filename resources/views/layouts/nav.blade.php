<nav class=" sticky top-0 z-50  mb-10   w-full bg-white border-b border-gray-200 dark:bg-gray-800 dark:border-gray-700">
    <div class="px-3 py-3 lg:px-5 lg:pl-3">
        <div class="flex items-center justify-between">
            <div class="flex items-center justify-start rtl:justify-end">
                <button type="button"
                    class="inline-flex items-center p-2 text-sm text-gray-500 rounded-lg sm:hidden hover:bg-gray-100 focus:outline-none focus:ring-2 focus:ring-gray-200 dark:text-gray-400 dark:hover:bg-gray-700 dark:focus:ring-gray-600">
                    <span class="sr-only">Open sidebar</span>
                    <svg class="w-6 h-6" aria-hidden="true" fill="currentColor" viewBox="0 0 20 20"
                        xmlns="http://www.w3.org/2000/svg">
                        <path clip-rule="evenodd" fill-rule="evenodd"
                            d="M2 4.75A.75.75 0 012.75 4h14.5a.75.75 0 010 1.5H2.75A.75.75 0 012 4.75zm0 10.5a.75.75 0 01.75-.75h7.5a.75.75 0 010 1.5h-7.5a.75.75 0 01-.75-.75zM2 10a.75.75 0 01.75-.75h14.5a.75.75 0 010 1.5H2.75A.75.75 0 012 10z">
                        </path>
                    </svg>
                </button>


                <a href="{{route('dashboard')}}" class="flex ms-2 md:me-24">
                    <img src="{{ asset('assets/logo.jpeg') }}" class="h-8 border rounded-full me-3"
                        alt="FlowBite Logo" />
                    <span
                        class="self-center text-xl font-semibold sm:text-2xl whitespace-nowrap text-yellow-400 ">{{ explode(' ', config('app.name'))[0] }}
                        <span class="text-green-600">{{ explode(' ', config('app.name'))[1] }}</span></span>
                </a>
            </div>
            <div class="flex items-center">
                <div class="flex items-center ms-3">

                    <button id="dropdownDefaultButton" data-dropdown-toggle="dropdown"
                        class="text-yellow-400 border-2 border-blue-700 hover:bg-blue-800 hover:text-slate-100 transition ease-in-out duration-300   rounded-lg text-md font-semibold px-5 py-2.5 text-center inline-flex items-center dark:bg-yellow-400 dark:hover:bg-yellow-400 dark:focus:ring-blue-800"
                        type="button">{{ Auth::user()->name }}<svg class="w-2.5 h-2.5 ms-3" aria-hidden="true"
                            xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 10 6">
                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="m1 1 4 4 4-4" />
                        </svg>
                    </button>

                    <!-- Dropdown profile -->
                    <div id="dropdown"
                        class="z-10 hidden bg-white divide-y divide-gray-100 rounded-lg shadow  w-36 dark:bg-gray-700">
                        <ul class="py-2 text-sm text-gray-700 dark:text-gray-200"
                            aria-labelledby="dropdownDefaultButton">
                            <li class=" ">
                                <div class="flex gap-2 pl-2 py-2  hover:bg-gray-200 ">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                        stroke-width="1.5" stroke="currentColor" class="size-6">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M17.982 18.725A7.488 7.488 0 0 0 12 15.75a7.488 7.488 0 0 0-5.982 2.975m11.963 0a9 9 0 1 0-11.963 0m11.963 0A8.966 8.966 0 0 1 12 21a8.966 8.966 0 0 1-5.982-2.275M15 9.75a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                                    </svg>


                                    <a href="{{route('profile.index')}}" class="   text-base font-semibold ">Profile</a>
                                </div>
                            </li>

                            <form method="POST" action="{{ route('logout') }}">
                                <li>
                                    @csrf
                                    <div class=" flex gap-2 pl-2  py-2  hover:bg-gray-200 ">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                            stroke-width="1.5" stroke="currentColor" class="size-6">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M8.25 9V5.25A2.25 2.25 0 0 1 10.5 3h6a2.25 2.25 0 0 1 2.25 2.25v13.5A2.25 2.25 0 0 1 16.5 21h-6a2.25 2.25 0 0 1-2.25-2.25V15M12 9l3 3m0 0-3 3m3-3H2.25" />
                                        </svg>


                                        <button type="submit" class="text-base font-semibold">Sign
                                            out</button>
                                    </div>
                                </li>
                            </form>
                        </ul>
                    </div>



                </div>
            </div>
        </div>
    </div>
</nav>




<aside id="logo-sidebar"
    class="fixed top-0 left-0 z-40 w-56 h-full pt-20 mb-20 transition-transform -translate-x-full bg-white border-r border-gray-200 sm:translate-x-0"
    aria-label="Sidebar">
    <div class="h-full px-3 pb-4 custom-scroll overflow-y-auto bg-white dark:bg-gray-800">
        <ul class="space-y-2 font-medium">
            @if (Auth::user()->role == 'superadmin')
                <li>
                    <a href="{{route('dashboard')}}"
                        class="flex items-center p-2  rounded-lg  {{ request()->routeIs('dashboard') ? 'text-gray-900 bg-gray-200' : 'text-gray-900 dark:text-white hover:bg-gray-200 dark:hover:bg-gray-700' }} group">
                        <svg class="w-6 h-6 transition duration-75" aria-hidden="true" xmlns="http://www.w3.org/2000/svg"
                            fill="currentColor" viewBox="0 0 22 21">
                            <path
                                d="M16.975 11H10V4.025a1 1 0 0 0-1.066-.998 8.5 8.5 0 1 0 9.039 9.039.999.999 0 0 0-1-1.066h.002Z" />
                            <path
                                d="M12.5 0c-.157 0-.311.01-.565.027A1 1 0 0 0 11 1.02V10h8.975a1 1 0 0 0 1-.935c.013-.188.028-.374.028-.565A8.51 8.51 0 0 0 12.5 0Z" />
                        </svg>
                        <span class="ms-3">Dashboard</span>
                    </a>
                </li>
                <li>
                    <a href="{{route('user.index')}}"
                        class="flex items-center p-2 rounded-lg text-gray-900 {{ request()->routeIs('user.*') ? ' bg-gray-200' : ' dark:text-white hover:bg-gray-200 dark:hover:bg-gray-700' }} group">

                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor"
                            class="w-6 h-6 transition duration-75">
                            <path fill-rule=" evenodd"
                                d="M18.685 19.097A9.723 9.723 0 0 0 21.75 12c0-5.385-4.365-9.75-9.75-9.75S2.25 6.615 2.25 12a9.723 9.723 0 0 0 3.065 7.097A9.716 9.716 0 0 0 12 21.75a9.716 9.716 0 0 0 6.685-2.653Zm-12.54-1.285A7.486 7.486 0 0 1 12 15a7.486 7.486 0 0 1 5.855 2.812A8.224 8.224 0 0 1 12 20.25a8.224 8.224 0 0 1-5.855-2.438ZM15.75 9a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0Z"
                                clip-rule="evenodd" />
                        </svg>
                        <span class="ms-3">User</span>
                    </a>
                </li>
                <li class="hs-accordion hover:text-gray-900" id="account-accordion">
                    <button type="button"
                        class="hs-accordion-toggle  flex items-center w-full p-2  text-base {{ request()->is('sepeda-listrik/*') ? 'bg-gray-200' : 'hover:bg-gray-200' }} transition duration-75 rounded-lg group"
                        aria-expanded="true" aria-controls="account-accordion-sub-1-collapse-1">
                        <svg id="Layer_1"
                            class="w-6 h-6 text-gray-500 transition duration-75 dark:text-gray-400 group-hover:text-gray-900 dark:group-hover:text-white"
                            data-name="Layer 1" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 81.04 122.88">
                            <title>electric-scooter</title>
                            <path
                                d="M47.47,22.41a10.05,10.05,0,1,0-13.9,0,10,10,0,0,0,13.9,0ZM43.11,46.25h4.16a1.09,1.09,0,0,1,1.09,1.09,1,1,0,0,1-.19.6l-9.9,16.9a1.09,1.09,0,0,1-2-.78l1.46-10.37-4.93.09a1.09,1.09,0,0,1-1.1-1.07,1.1,1.1,0,0,1,.15-.57l9.74-16.89a1.09,1.09,0,0,1,2,.7l-.5,10.3ZM32.82,104.67h15.4v10.51a7.72,7.72,0,0,1-7.7,7.7h0a7.72,7.72,0,0,1-7.7-7.7V104.67Zm5-33.74H43.2A11.88,11.88,0,0,1,55.05,82.79v17a2,2,0,0,1-2,2H28a2,2,0,0,1-2-2v-17A11.9,11.9,0,0,1,37.85,70.93Zm5.35,4H37.85A7.89,7.89,0,0,0,30,82.79v15H51.06v-15a7.89,7.89,0,0,0-7.86-7.87ZM54.89,23.38A20.38,20.38,0,0,1,70.53,43.12v37.6a20.21,20.21,0,0,1-6,14.32,20.8,20.8,0,0,1-3.43,2.77V92.43l.42-.4a16,16,0,0,0,4.71-11.31V43.12a16.09,16.09,0,0,0-15.68-16,15.09,15.09,0,0,1-9.66,3c-5,0-8-1.34-10.41-3a16.05,16.05,0,0,0-15.72,16v37.6a16,16,0,0,0,4.6,11.21l.1.1.42.4v5.38A20.8,20.8,0,0,1,16.48,95l-.12-.12a20.25,20.25,0,0,1-5.84-14.2V43.12a20.18,20.18,0,0,1,6-14.32h0a20.39,20.39,0,0,1,9.66-5.41,11.12,11.12,0,0,0-7.8-3.1H5.17c-6.89,0-6.89-10.42,0-10.42H18.34C28,9.86,27.43,0,40.92,0,53.21,0,53.16,9.86,62.7,9.86H75.88c6.89,0,6.89,10.42,0,10.42H62.7a11.24,11.24,0,0,0-7.81,3.1Z" />
                        </svg>
                        <span
                            class="pt-0.5 ms-3 text-base text-left font-medium rtl:text-right whitespace-nowrap text-gray-900">Sepeda
                            Listrik</span>
                        <svg class="hs-accordion-active:block ms-auto hidden size-4 text-gray-600 group-hover:text-gray-500 dark:text-neutral-400"
                            xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="m18 15-6-6-6 6" />
                        </svg>

                        <svg class="hs-accordion-active:hidden ms-auto block size-4 text-gray-600 group-hover:text-gray-500 dark:text-neutral-400"
                            xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="m6 9 6 6 6-6" />
                        </svg>
                    </button>

                    <div id="account-accordion-sub-1-collapse-1"
                        class="hs-accordion-content w-full overflow-hidden transition-[height] duration-300 hidden"
                        role="region" aria-labelledby="account-accordion">
                        <ul class="pt-1 ps-9 space-y-1">
                            <li>
                                <a class="flex items-center gap-x-3 py-2 px-2.5 text-sm text-gray-700 rounded-lg {{ request()->routeIs('stok.*') ? 'bg-gray-200' : 'hover:bg-gray-200' }} focus:outline-none focus:bg-gray-200 dark:bg-neutral-800 dark:text-neutral-400 dark:hover:text-neutral-300 dark:focus:text-neutral-300"
                                    href="{{route('stok.index')}}">
                                    Stok
                                </a>
                            </li>
                            <li>
                                <a class="flex items-center gap-x-3 py-2 px-2.5 text-sm text-gray-700 rounded-lg {{ request()->routeIs('barang_masuk.*') ? 'bg-gray-200' : 'hover:bg-gray-200' }} focus:outline-none focus:bg-gray-200 dark:bg-neutral-800 dark:text-neutral-400 dark:hover:text-neutral-300 dark:focus:text-neutral-300"
                                    href="{{route('barang_masuk.index')}}">
                                    Barang Masuk
                                </a>
                            </li>
                        </ul>
                    </div>
                </li>
                <!-- SPAREPART -->
                <li class="hs-accordion" id="sparepart-accordion">
                    <button type="button"
                        class="hs-accordion-toggle  flex items-center w-full p-2  text-base {{ request()->is('sparepart/*') ? 'bg-gray-200' : 'hover:bg-gray-200' }} transition duration-75 rounded-lg group"
                        aria-expanded="true" aria-controls="sparepart-accordion-sub-1-collapse-1">
                        <svg class="w-6 h-6  transition duration-75" xmlns="http://www.w3.org/2000/svg" fill="none"
                            viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M11.42 15.17 17.25 21A2.652 2.652 0 0 0 21 17.25l-5.877-5.877M11.42 15.17l2.496-3.03c.317-.384.74-.626 1.208-.766M11.42 15.17l-4.655 5.653a2.548 2.548 0 1 1-3.586-3.586l6.837-5.63m5.108-.233c.55-.164 1.163-.188 1.743-.14a4.5 4.5 0 0 0 4.486-6.336l-3.276 3.277a3.004 3.004 0 0 1-2.25-2.25l3.276-3.276a4.5 4.5 0 0 0-6.336 4.486c.091 1.076-.071 2.264-.904 2.95l-.102.085m-1.745 1.437L5.909 7.5H4.5L2.25 3.75l1.5-1.5L7.5 4.5v1.409l4.26 4.26m-1.745 1.437 1.745-1.437m6.615 8.206L15.75 15.75M4.867 19.125h.008v.008h-.008v-.008Z" />
                        </svg>

                        <span
                            class="pt-0.5 ms-3 text-base text-left font-medium rtl:text-right whitespace-nowrap text-gray-900">Sparepart
                        </span>

                        <svg class="hs-accordion-active:block ms-auto hidden size-4 text-gray-600 group-hover:text-gray-500 dark:text-neutral-400"
                            xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="m18 15-6-6-6 6" />
                        </svg>

                        <svg class="hs-accordion-active:hidden ms-auto block size-4 text-gray-600 group-hover:text-gray-500 dark:text-neutral-400"
                            xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="m6 9 6 6 6-6" />
                        </svg>
                    </button>

                    <div id="sparepart-accordion-sub-1-collapse-1"
                        class="hs-accordion-content w-full overflow-hidden transition-[height] duration-300 hidden"
                        role="region" aria-labelledby="sparepart-accordion">
                        <ul class="pt-1 ps-9 space-y-1">
                            <li>
                                <a class="flex items-center gap-x-3 py-2 px-2.5 text-sm text-gray-700 rounded-lg {{ request()->routeIs('stok_sparepart.*') ? 'bg-gray-200' : 'hover:bg-gray-200' }}  focus:outline-none focus:bg-gray-200 dark:bg-neutral-800 dark:text-neutral-400 dark:hover:text-neutral-300 dark:focus:text-neutral-300"
                                    href="{{route('stok_sparepart.index')}}">
                                    Sparepart Stok
                                </a>
                            </li>
                            <li>
                                <a class="flex items-center gap-x-3 py-2 px-2.5 text-sm text-gray-700 rounded-lg {{ request()->routeIs('barang_masuk_sparepart.*') ? 'bg-gray-200' : 'hover:bg-gray-200' }}  focus:outline-none focus:bg-gray-200 dark:bg-neutral-800 dark:text-neutral-400 dark:hover:text-neutral-300 dark:focus:text-neutral-300"
                                    href="{{route('barang_masuk_sparepart.index')}}">
                                    Sparepart Masuk
                                </a>
                            </li>


                        </ul>
                    </div>
                </li>
                <li class="hs-accordion" id="transaksi-accordion">
                    <button type="button"
                        class="hs-accordion-toggle  flex items-center w-full p-2  text-base {{ request()->is('transaksi/*') ? 'bg-gray-200' : 'hover:bg-gray-200' }} transition duration-75 rounded-lg group"
                        aria-expanded="true" aria-controls="transaksi-accordion-sub-1-collapse-1">
                        <svg class="w-6 h-6 text-gray-800 dark:text-white" aria-hidden="true"
                            xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M5 18h14M5 18v3h14v-3M5 18l1-9h12l1 9M16 6v3m-4-3v3m-2-6h8v3h-8V3Zm-1 9h.01v.01H9V12Zm3 0h.01v.01H12V12Zm3 0h.01v.01H15V12Zm-6 3h.01v.01H9V15Zm3 0h.01v.01H12V15Zm3 0h.01v.01H15V15Z" />
                        </svg>
                        <span
                            class="pt-0.5 ms-3 text-base text-left font-medium rtl:text-right whitespace-nowrap text-gray-900">Transaksi
                        </span>

                        <svg class="hs-accordion-active:block ms-auto hidden size-4 text-gray-600 group-hover:text-gray-500 dark:text-neutral-400"
                            xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="m18 15-6-6-6 6" />
                        </svg>

                        <svg class="hs-accordion-active:hidden ms-auto block size-4 text-gray-600 group-hover:text-gray-500 dark:text-neutral-400"
                            xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="m6 9 6 6 6-6" />
                        </svg>
                    </button>

                    <div id="transaksi-accordion-sub-1-collapse-1"
                        class="hs-accordion-content w-full overflow-hidden transition-[height] duration-300 hidden"
                        role="region" aria-labelledby="transaksi-accordion">
                        <ul class="pt-1 ps-9 space-y-1">
                            <li>
                                <a class="flex items-center gap-x-3 py-2 px-2.5 text-sm text-gray-700 rounded-lg {{ request()->routeIs('transaksi_jual.*') ? 'bg-gray-200' : 'hover:bg-gray-200' }} focus:outline-none focus:bg-gray-200 dark:bg-neutral-800 dark:text-neutral-400 dark:hover:text-neutral-300 dark:focus:text-neutral-300"
                                    href="{{route('transaksi_jual.index')}}">
                                    Sepeda
                                </a>
                            </li>
                            <li>
                                <a class="flex items-center gap-x-3 py-2 px-2.5 text-sm text-gray-700 rounded-lg {{ request()->routeIs('transaksi_service.*') ? 'bg-gray-200' : 'hover:bg-gray-200' }} focus:outline-none focus:bg-gray-200 dark:bg-neutral-800 dark:text-neutral-400 dark:hover:text-neutral-300 dark:focus:text-neutral-300"
                                    href="{{route('transaksi_service.create')}}">
                                    Sparepart / Service
                                </a>
                            </li>
                        </ul>
                    </div>
                </li>
                <li class="hs-accordion" id="pemasukan-accordion">
                    <button type="button"
                        class="hs-accordion-toggle  flex items-center w-full p-2  text-base {{ request()->is('pemasukan/*') ? 'bg-gray-200' : 'hover:bg-gray-200' }} transition duration-75 rounded-lg group"
                        aria-expanded="true" aria-controls="pemasukan-accordion-sub-1-collapse-1">
                        <svg class="w-6 h-6 text-gray-800 dark:text-white" aria-hidden="true"
                            xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M3 15v3c0 .5523.44772 1 1 1h9.5M3 15v-4m0 4h9m-9-4V6c0-.55228.44772-1 1-1h16c.5523 0 1 .44772 1 1v5H3Zm5 0v8m4-8v8m5.9001-1.0999L16 16m0 0 1.9001-1.9001M16 16h5" />
                        </svg>
                        <span
                            class="pt-0.5 ms-3 text-base text-left font-medium rtl:text-right whitespace-nowrap text-gray-900">Pemasukan
                        </span>

                        <svg class="hs-accordion-active:block ms-auto hidden size-4 text-gray-600 group-hover:text-gray-500 dark:text-neutral-400"
                            xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="m18 15-6-6-6 6" />
                        </svg>

                        <svg class="hs-accordion-active:hidden ms-auto block size-4 text-gray-600 group-hover:text-gray-500 dark:text-neutral-400"
                            xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="m6 9 6 6 6-6" />
                        </svg>
                    </button>

                    <div id="pemasukan-accordion-sub-1-collapse-1"
                        class="hs-accordion-content w-full overflow-hidden transition-[height] duration-300 hidden"
                        role="region" aria-labelledby="pemasukan-accordion">
                        <ul class="pt-1 ps-9 space-y-1">
                            <li>
                                <a class="flex items-center gap-x-3 py-2 px-2.5 text-sm text-gray-700 rounded-lg {{ request()->routeIs('pemasukan.*') ? 'bg-gray-200' : 'hover:bg-gray-200' }} focus:outline-none focus:bg-gray-200 dark:bg-neutral-800 dark:text-neutral-400 dark:hover:text-neutral-300 dark:focus:text-neutral-300"
                                    href="{{route('pemasukan.index')}}">
                                    Sepeda
                                </a>
                            </li>
                            <li>
                                <a class="flex items-center gap-x-3 py-2 px-2.5 text-sm text-gray-700 rounded-lg {{ request()->routeIs('pemasukan_service.*') ? 'bg-gray-200' : 'hover:bg-gray-200' }} focus:outline-none focus:bg-gray-200 dark:bg-neutral-800 dark:text-neutral-400 dark:hover:text-neutral-300 dark:focus:text-neutral-300"
                                    href="{{route('pemasukan_service.index')}}">
                                    Sparepart / Service
                                </a>
                            </li>
                        </ul>
                    </div>
                </li>

                <li>
                    <a href="{{route('pengeluaran.index')}}"
                        class="flex items-center p-2  rounded-lg  {{ request()->routeIs('pengeluaran.*') ? 'text-gray-900 bg-gray-200' : 'text-gray-900 dark:text-white hover:bg-gray-200 dark:hover:bg-gray-700' }} group">
                        <svg class="w-6 h-6 text-gray-800 dark:text-white" aria-hidden="true"
                            xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M3 15v3c0 .5523.44772 1 1 1h9.5M3 15v-4m0 4h9m-9-4V6c0-.55228.44772-1 1-1h16c.5523 0 1 .44772 1 1v5H3Zm5 0v8m4-8v8m7.0999-1.0999L21 16m0 0-1.9001-1.9001M21 16h-5" />
                        </svg>
                        <span class=" ms-3">Pengeluaran </span>
                    </a>
                </li>
                <li>
                    <a href="{{route('tagihan.index')}}"
                        class="flex items-center p-2 rounded-lg {{ request()->routeIs('tagihan.*') ? 'text-gray-900 bg-gray-200' : 'text-gray-900 dark:text-white hover:bg-gray-200 dark:hover:bg-gray-700' }} group">
                        <svg class="w-6 h-6" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                            fill="none" viewBox="0 0 24 24">
                            <path stroke="currentColor" stroke-linecap="round" stroke-width="2"
                                d="M8 7V6a1 1 0 0 1 1-1h11a1 1 0 0 1 1 1v7a1 1 0 0 1-1 1h-1M3 18v-7a1 1 0 0 1 1-1h11a1 1 0 0 1 1 1v7a1 1 0 0 1-1 1H4a1 1 0 0 1-1-1Zm8-3.5a1.5 1.5 0 1 1-3 0 1.5 1.5 0 0 1 3 0Z" />
                        </svg>
                        <span class=" ms-3">Tagihan </span>
                    </a>
                </li>
                <li class="hs-accordion hover:text-gray-900" id="account-accordion">
                    <button type="button"
                        class="hs-accordion-toggle  flex items-center w-full p-2  text-base text-gray-900 transition duration-75 rounded-lg group hover:bg-gray-200 dark:text-white dark:hover:bg-gray-700"
                        aria-expanded="true" aria-controls="account-accordion-sub-1-collapse-1">

                        <svg class="w-6 h-6 " aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                            fill="none" viewBox="0 0 24 24">
                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M10 3v4a1 1 0 0 1-1 1H5m4 8h6m-6-4h6m4-8v16a1 1 0 0 1-1 1H6a1 1 0 0 1-1-1V7.914a1 1 0 0 1 .293-.707l3.914-3.914A1 1 0 0 1 9.914 3H18a1 1 0 0 1 1 1Z" />
                        </svg>
                        <span
                            class="ms-3">Laporan</span>
                        <svg class="hs-accordion-active:block ms-auto hidden size-4 text-gray-600 group-hover:text-gray-500 dark:text-neutral-400"
                            xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="m18 15-6-6-6 6" />
                        </svg>
                        <svg class="hs-accordion-active:hidden ms-auto block size-4 text-gray-600 group-hover:text-gray-500 dark:text-neutral-400"
                            xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="m6 9 6 6 6-6" />
                        </svg>
                    </button>

                    <div id="account-accordion-sub-1-collapse-1"
                        class="hs-accordion-content w-full overflow-hidden transition-[height] duration-300 hidden"
                        role="region" aria-labelledby="account-accordion">
                        <ul class="pt-1 ps-9 space-y-1">
                            <li>
                                <a class="flex items-center gap-x-3 py-2 px-2.5 text-sm text-gray-700 rounded-lg hover:bg-gray-200 focus:outline-none focus:bg-gray-200 dark:bg-neutral-800 dark:text-neutral-400 dark:hover:text-neutral-300 dark:focus:text-neutral-300"
                                    href="{{route('laporan.index')}}">
                                    Laporan Keuangan
                                </a>
                            </li>
                            <li>
                                <a class="flex items-center gap-x-3 py-2 px-2.5 text-sm text-gray-700 rounded-lg hover:bg-gray-200 focus:outline-none focus:bg-gray-200 dark:bg-neutral-800 dark:text-neutral-400 dark:hover:text-neutral-300 dark:focus:text-neutral-300"
                                    href="{{route('laporan-penjualan.index')}}">
                                    Laporan Penjualan
                                </a>
                            </li>

                        </ul>
                    </div>
                </li>


            @else
                <li>
                    <a href="{{route('dashboard')}}"
                        class="flex items-center p-2 text-gray-900 rounded-lg dark:text-white hover:bg-gray-200 dark:hover:bg-gray-700 group">
                        <svg class="w-5 h-5 text-gray-500 transition duration-75 dark:text-gray-400 group-hover:text-gray-900 dark:group-hover:text-white"
                            aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 22 21">
                            <path
                                d="M16.975 11H10V4.025a1 1 0 0 0-1.066-.998 8.5 8.5 0 1 0 9.039 9.039.999.999 0 0 0-1-1.066h.002Z" />
                            <path
                                d="M12.5 0c-.157 0-.311.01-.565.027A1 1 0 0 0 11 1.02V10h8.975a1 1 0 0 0 1-.935c.013-.188.028-.374.028-.565A8.51 8.51 0 0 0 12.5 0Z" />
                        </svg>
                        <span class="ms-3">Dashboard</span>
                    </a>
                </li>
                <li>
                    <a href="{{route('transaksi_jual.index')}}"
                        class="flex items-center p-2 pl-1 text-gray-900 rounded-lg dark:text-white hover:bg-gray-200 dark:hover:bg-gray-700 group">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor"
                            class="w-6 h-6 text-gray-500 transition duration-75 dark:text-gray-400 group-hover:text-gray-900 dark:group-hover:text-white">
                            <path
                                d="M10.464 8.746c.227-.18.497-.311.786-.394v2.795a2.252 2.252 0 0 1-.786-.393c-.394-.313-.546-.681-.546-1.004 0-.323.152-.691.546-1.004ZM12.75 15.662v-2.824c.347.085.664.228.921.421.427.32.579.686.579.991 0 .305-.152.671-.579.991a2.534 2.534 0 0 1-.921.42Z" />
                            <path fill-rule="evenodd"
                                d="M12 2.25c-5.385 0-9.75 4.365-9.75 9.75s4.365 9.75 9.75 9.75 9.75-4.365 9.75-9.75S17.385 2.25 12 2.25ZM12.75 6a.75.75 0 0 0-1.5 0v.816a3.836 3.836 0 0 0-1.72.756c-.712.566-1.112 1.35-1.112 2.178 0 .829.4 1.612 1.113 2.178.502.4 1.102.647 1.719.756v2.978a2.536 2.536 0 0 1-.921-.421l-.879-.66a.75.75 0 0 0-.9 1.2l.879.66c.533.4 1.169.645 1.821.75V18a.75.75 0 0 0 1.5 0v-.81a4.124 4.124 0 0 0 1.821-.749c.745-.559 1.179-1.344 1.179-2.191 0-.847-.434-1.632-1.179-2.191a4.122 4.122 0 0 0-1.821-.75V8.354c.29.082.559.213.786.393l.415.33a.75.75 0 0 0 .933-1.175l-.415-.33a3.836 3.836 0 0 0-1.719-.755V6Z"
                                clip-rule="evenodd" />
                        </svg>
                        <span class="ms-2">Transaksi
                            Jual</span></a>
                </li>

                <li>
                    <a href="{{route('transaksi_service.create')}}"
                        class="flex items-center p-2 text-gray-900 rounded-lg dark:text-white hover:bg-gray-200 dark:hover:bg-gray-700 group">
                        <i
                            class="fa-solid fa-toolbox  w-7 h-max   text-gray-500 transition duration-75 dark:text-gray-400 group-hover:text-gray-900 dark:group-hover:text-white"></i>


                        <span class=" p-0 h-max ">Transaksi Service</span>
                    </a>
                </li>

                <li>
                    <a href="{{route('pengeluaran.index')}}"
                        class="flex items-center p-2 text-gray-900 rounded-lg dark:text-white hover:bg-gray-200 dark:hover:bg-gray-700 group">
                        <svg class="w-6 h-6" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                            fill="none" viewBox="0 0 24 24">
                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M3 15v3c0 .5523.44772 1 1 1h9.5M3 15v-4m0 4h9m-9-4V6c0-.55228.44772-1 1-1h16c.5523 0 1 .44772 1 1v5H3Zm5 0v8m4-8v8m7.0999-1.0999L21 16m0 0-1.9001-1.9001M21 16h-5" />
                        </svg>
                        <span class=" p-0 h-max ">Pengeluaran </span>
                    </a>
                </li>
                <li>
                    <a href="{{route('pemasukan.index')}}"
                        class="flex items-center p-2 text-gray-900 rounded-lg dark:text-white hover:bg-gray-200 dark:hover:bg-gray-700 group">


                        <i
                            class="fa-solid fa-chart-mixed-up-circle-dollar w-5 h-5   text-gray-500 transition duration-75 dark:text-gray-400 group-hover:text-gray-900 dark:group-hover:text-white"></i>

                        <span class="ms-2 p-0 h-max ">Pemasukan </span>
                    </a>
                </li>
                <li>
                    <a href="{{route('pemasukan_service.index')}}"
                        class="flex items-center p-2 text-gray-900 rounded-lg dark:text-white hover:bg-gray-200 dark:hover:bg-gray-700 group">


                        <i
                            class="fa-solid fa-chart-mixed-up-circle-dollar w-5 h-5   text-gray-500 transition duration-75 dark:text-gray-400 group-hover:text-gray-900 dark:group-hover:text-white"></i>

                        <span class="ms-2 p-0 h-max ">Pemasukan Service </span>
                    </a>
                </li>
                <li>
                    <a href="{{route('tagihan.index')}}"
                        class="flex items-center p-2 text-gray-900 rounded-lg dark:text-white hover:bg-gray-100 dark:hover:bg-gray-700 group">


                        <i
                            class="fa-sharp fa-solid fa-bell-exclamation w-7 h-max   text-gray-500 transition duration-75 dark:text-gray-400 group-hover:text-gray-900 dark:group-hover:text-white"></i>
                        <span class="ms-0 p-0 h-max ">Tagihan </span>
                    </a>
                </li>
            @endif





        </ul>
    </div>
</aside>
<script>
    window.addEventListener('DOMContentLoaded', function () {
        // Select the button and the sidebar
        const toggleButton = document.querySelector('button[type="button"]');
        const sidebar = document.getElementById('logo-sidebar');

        // Add click event listener to the button
        toggleButton.addEventListener('click', function () {
            // Toggle the 'translate-x-0' and '-translate-x-full' classes
            if (sidebar.classList.contains('-translate-x-full')) {
                sidebar.classList.remove('-translate-x-full');
                sidebar.classList.add('translate-x-0');
            } else {
                sidebar.classList.remove('translate-x-0');
                sidebar.classList.add('-translate-x-full');
            }
        });
    });
</script>