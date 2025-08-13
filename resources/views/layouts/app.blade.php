<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DashboardKit</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100">
    <div class="flex">
        <!-- Sidebar -->
        <aside class="w-64 bg-gray-900 text-white min-h-screen">
            <div class="p-4 text-xl font-bold">DashboardKit</div>
            <nav>
                <ul>
                    <!-- Navigation -->
                    <p class="text-purple-500 px-11 py-2">Navigation</p>
                    <li class="mt-3">
                        <details class="group">
                            <summary class="flex items-center space-x-3 p-2 px-11 rounded hover:bg-[#4E71BC] cursor-pointer list-none">
                                <img src="/assets/dashboard.png" alt="File icon" width="24" height="24" />
                                <span>Dashboard</span>
                                <svg class="w-4 h-4 ml-auto transition-transform group-open:rotate-180" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M19 9l-7 7-7-7" />
                                </svg>
                            </summary>

                            <ul class="pl-14 mt-1 space-y-1">
                                <li>
                                    <a href="/akun" class="block px-4 py-2 rounded hover:bg-[#4E71BC]">Seats</a>
                                </li>
                                <li>
                                    <a href="/film" class="block px-4 py-2 rounded hover:bg-[#4E71BC]">Film</a>
                                </li>
                                <li>
                                    <a href="/promo" class="block px-4 py-2 rounded hover:bg-[#4E71BC]">Promo</a>
                                </li>
                            </ul>
                        </details>
                    </li>

                    <!-- Elements -->
                    <p class="text-purple-500 px-11 py-2 pb-0">Elements</p>
                    <p class="text-gray-500 px-11 py-2 pt-0 text-xs">UI Components</p>

                    <li>
                        <a href="/" class="flex items-center mt-3 space-x-3 p-2 px-11 rounded hover:bg-[#4E71BC]">
                            <img src="/assets/kota.png" alt="File icon" width="24" height="24" />
                            <span>Kota</span>
                        </a>
                    </li>

                    <li>
                        <a href="/" class="flex items-center mt-3 space-x-3 p-2 px-11 rounded hover:bg-[#4E71BC]">
                            <img src="/assets/cinema.png" alt="File icon" width="24" height="24" />
                            <span>Studio</span>
                        </a>
                    </li>

                    <li>
                        <a href="/" class="flex items-center mt-3 space-x-3 p-2 px-11 rounded hover:bg-[#4E71BC]">
                            <img src="/assets/hotel.png" alt="File icon" width="24" height="24" />
                            <span>Color</span>
                        </a>
                    </li>

                    <li>
                        <a href="/" class="flex items-center mt-3 space-x-3 p-2 px-11 rounded hover:bg-[#4E71BC]">
                            <img src="/assets/hotel.png" alt="File icon" width="24" height="24" />
                            <span>Icons</span>
                        </a>
                    </li>


                </ul>
            </nav>
        </aside>

        <!-- Main Content -->
        <div class="flex-1">
            <!-- Navbar -->
            <header class="bg-white shadow p-4 flex justify-between items-center">
                <div>
                    <span class="px-2 py-1 bg-purple-100 text-purple-600 rounded">Level</span>
                </div>
                <div class="flex items-center space-x-3">
                    <span>Joseph William</span>
                    <img src="assets/kucing.jpg" class="h-10 w-10" alt="Profile">
                </div>
            </header>

            <!-- Page Content -->
            <main class="p-6">
                @yield('content')
            </main>
        </div>
    </div>
</body>

</html>