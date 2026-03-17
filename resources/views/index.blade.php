<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>FarmPoint</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet" />

    @vite('resources/css/app.css')
</head>

<body class="bg-green-50 text-stone-800 antialiased">

<header class="w-full border-b border-green-200 bg-white">
    <div class="max-w-7xl mx-auto px-6 py-4 flex items-center justify-between">

        <div class="text-2xl font-semibold text-green-700 flex items-center gap-2">
            <flux:icon.tractor class="w-6 h-6" />
            <span>FarmPoint</span>
        </div>


    @if (Route::has('login'))
            <nav class="flex items-center gap-4">
                @auth
                    <a href="{{ route('dashboard') }}"
                       class="px-5 py-2 bg-green-600 text-white rounded-lg text-sm font-medium hover:bg-green-700 transition">
                        Dashboard
                    </a>
                @else
                    <a href="{{ route('login') }}"
                       class="px-5 py-2 border border-green-600 text-green-700 rounded-lg text-sm font-medium hover:bg-green-50 transition">
                        Log in
                    </a>

                    @if (Route::has('register'))
                        <a href="{{ route('register') }}"
                           class="px-5 py-2 bg-green-600 text-white rounded-lg text-sm font-medium hover:bg-green-700 transition">
                            Register
                        </a>
                    @endif
                @endauth
            </nav>
        @endif

    </div>
</header>

<main>

    {{-- HERO --}}
    <section class="bg-green-700 text-white">
        <div class="max-w-7xl mx-auto px-6 py-20 grid lg:grid-cols-2 gap-12 items-center">

            <div>
                <h1 class="text-5xl font-bold leading-tight">
                    Connecting Local Farmers With Fresh-Loving Customers
                </h1>

                <p class="mt-6 text-green-100 text-lg">
                    Farmers often struggle to sell their harvest in time, leading to food waste.
                    FarmPoint helps organize produce distribution so customers can easily buy
                    fresh vegetables directly from local farms.
                </p>

                <div class="mt-8 flex gap-4 flex-wrap">
                    <a href="#" class="bg-white text-green-700 px-6 py-3 rounded-lg font-semibold hover:bg-green-100 transition">
                        Browse Fresh Produce
                    </a>

                    <a href="#" class="border border-white px-6 py-3 rounded-lg font-semibold hover:bg-green-600 transition">
                        Learn how it works
                    </a>
                </div>
            </div>

            <div class="bg-green-600 h-80 rounded-2xl flex items-center justify-center shadow-inner overflow-hidden">
                <img
                    src="{{ asset('pictures/farm.jpg') }}"
                    alt="Farm illustration"
                    class="w-full h-full object-cover"
                >
            </div>


        </div>
    </section>

    {{-- HOW IT WORKS --}}
    <section class="py-20">
        <div class="max-w-6xl mx-auto px-6 text-center">
            <h2 class="text-3xl font-bold text-green-800">How FarmPoint Works</h2>

            <div class="grid md:grid-cols-4 gap-8 mt-12">

                <div class="bg-white p-6 rounded-xl shadow">
                    <div class="text-3xl">🌾</div>
                    <h3 class="font-semibold mt-3">Harvest Drop-off</h3>
                    <p class="text-sm text-gray-600 mt-2">Farmers bring fresh produce to FarmPoint hubs.</p>
                </div>

                <div class="bg-white p-6 rounded-xl shadow">
                    <div class="text-3xl">📦</div>
                    <h3 class="font-semibold mt-3">Smart Organization</h3>
                    <p class="text-sm text-gray-600 mt-2">Products are grouped for efficient distribution.</p>
                </div>

                <div class="bg-white p-6 rounded-xl shadow">
                    <div class="text-3xl">🛒</div>
                    <h3 class="font-semibold mt-3">Browse & Buy</h3>
                    <p class="text-sm text-gray-600 mt-2">Customers explore and purchase local vegetables.</p>
                </div>

                <div class="bg-white p-6 rounded-xl shadow">
                    <div class="text-3xl">⏱️</div>
                    <h3 class="font-semibold mt-3">Reduce Waste</h3>
                    <p class="text-sm text-gray-600 mt-2">Soon-expiring products are prioritized.</p>
                </div>

            </div>
        </div>
    </section>

    {{-- BENEFITS --}}
    <section class="py-20">
        <div class="max-w-6xl mx-auto px-6 grid md:grid-cols-2 gap-10">

            <div class="bg-white p-8 rounded-xl shadow">
                <h3 class="text-2xl font-bold text-green-800">For Farmers</h3>
                <ul class="mt-4 space-y-2 text-gray-600">
                    <li>✔ Sell harvest faster</li>
                    <li>✔ Reduce unsold produce</li>
                    <li>✔ Reach more local customers</li>
                    <li>✔ Earn fair prices</li>
                </ul>
            </div>

            <div class="bg-white p-8 rounded-xl shadow">
                <h3 class="text-2xl font-bold text-green-800">For Customers</h3>
                <ul class="mt-4 space-y-2 text-gray-600">
                    <li>✔ Buy fresh local food</li>
                    <li>✔ See which farm your food comes from</li>
                    <li>✔ Support sustainability</li>
                    <li>✔ Help reduce food waste</li>
                </ul>
            </div>

        </div>
    </section>

</main>

<footer class="bg-green-900 text-green-100 py-8 mt-20">
    <div class="max-w-7xl mx-auto px-6 text-center space-y-2">

        <div class="text-xl font-bold flex items-center justify-center gap-2">
            <flux:icon.tractor class="w-6 h-6" />
            <span>FarmPoint</span>
        </div>



        <p class="text-sm">
            Reducing food waste by connecting farms and communities.
        </p>

        <p class="text-sm text-green-200">
            &copy {{ date('Y') }} FarmPoint. All rights reserved.
        </p>

        <p class="text-xs text-green-300">
            Made by speedrun.com
        </p>

    </div>
</footer>

</body>
</html>
