{{-- resources/views/components/layouts/auth/split.blade.php --}}
    <!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">
<head>
    @include('partials.head')
</head>
<body class="min-h-screen antialiased">
<div class="relative grid h-dvh grid-cols-1 items-center px-8 sm:px-0 lg:grid-cols-2 lg:px-0">
    <div class="absolute inset-0">
        <img
            src="{{ asset('pictures/farm.jpg') }}"
            alt="Farm background"
            class="h-full w-full object-cover"
        />
    </div>

    <div class="absolute inset-0 bg-black/60 lg:left-1/2"></div>

    <div class="relative z-30 hidden self-start p-10 lg:flex lg:col-start-1 lg:justify-start">
        <a href="{{ route('home') }}" class="flex items-center gap-2 text-lg font-medium text-white" wire:navigate>
            <span class="flex h-9 w-9 items-center justify-center rounded-md">
                <x-app-logo-icon class="size-9 fill-current text-white" />
            </span>
            <span>{{ config('app.name', 'Laravel') }}</span>
        </a>
    </div>

    {{-- Bottom-left farm quote (desktop) --}}
    {{-- resources/views/components/layouts/auth/split.blade.php --}}
    @php
        $farmQuotes = [
            ['text' => 'To forget how to dig the earth and tend the soil is to forget ourselves.', 'author' => 'Mahatma Gandhi'],
            ['text' => 'The farmer has to be an optimist or he wouldn’t still be a farmer.', 'author' => 'Will Rogers'],
            ['text' => 'Agriculture is our wisest pursuit, because it will in the end contribute most to real wealth, good morals, and happiness.', 'author' => 'Thomas Jefferson'],
            ['text' => 'Farming looks mighty easy when your plow is a pencil and you’re a thousand miles from the corn field.', 'author' => 'Dwight D. Eisenhower'],
            ['text' => 'The ultimate goal of farming is not the growing of crops, but the cultivation and perfection of human beings.', 'author' => 'Masanobu Fukuoka'],
        ];

        $quote = $farmQuotes[array_rand($farmQuotes)];
    @endphp

    <div class="pointer-events-none absolute bottom-0 left-0 z-30 hidden max-w-xl p-10 text-white lg:block">
        <blockquote class="space-y-2">
            <p class="text-lg leading-relaxed">“{{ $quote['text'] }}”</p>
            <footer class="text-sm text-white/80">— {{ $quote['author'] }}</footer>
        </blockquote>
    </div>


    <div class="relative z-20 w-full lg:col-start-2 lg:p-8">
        <div class="mx-auto flex w-full max-w-[350px] flex-col justify-center space-y-6">
            <a href="{{ route('home') }}" class="z-20 flex flex-col items-center gap-2 font-medium lg:hidden" wire:navigate>
                <span class="flex h-9 w-9 items-center justify-center rounded-md">
                    <x-app-logo-icon class="size-9 fill-current text-white" />
                </span>
                <span class="sr-only">{{ config('app.name', 'Laravel') }}</span>
            </a>
            {{ $slot }}
        </div>
    </div>
</div>
@fluxScripts
</body>
</html>
