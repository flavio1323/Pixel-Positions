<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Pixel Positions</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Hanken+Grotesk:wght@300;400;500&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-black text-white font-hanken-grotesk">
    <div class="container mx-auto px-10">
        <nav class="flex justify-between items-center py-4 border-b border-white/20">
            <div class="px-16">
                <a href="/">
                    <img src="{{ Vite::asset('resources/images/logo.svg') }}" alt="Pixel Positions Logo" style="">
                </a>
            </div>
                <div class="space-x-6 font-bold">
                    @php
                        $navLinks = [
                            ['url' => '/jobs', 'label' => 'Jobs', 'pattern' => 'jobs*'],
                            ['url' => '/careers', 'label' => 'Careers', 'pattern' => 'careers*'],
                            ['url' => '/salaries', 'label' => 'Salaries', 'pattern' => 'salaries*'],
                            ['url' => '/companies', 'label' => 'Companies', 'pattern' => 'companies*'],
                        ];
                    @endphp
                    @foreach ($navLinks as $link)
                        <a href="{{ $link['url'] }}"
                        class="{{ request()->is($link['pattern']) ? 'text-blue-800' : '' }} hover:text-blue-800 transition-colors duration-300">
                            {{ $link['label'] }}
                        </a>
                    @endforeach
                </div>
            @auth
            <div class="space-x-6 font-bold flex pr-16">
                <a href="/jobs/create">Post a Job</a>

                <form method='POST' action='/logout'>
                    @csrf
                    @method('DELETE')
                    <button>Log Out</button>
                </form>
            </div>
            @endauth
            @guest
            <div class="space-x-6 font-bold flex pr-16">
                @php
                    $authLinks = [
                        ['url' => '/login', 'label' => 'Log In', 'pattern' => 'login'],
                        ['url' => '/register', 'label' => 'Register', 'pattern' => 'register'],
                    ];
                @endphp
                @foreach ($authLinks as $link)
                    <a href="{{ $link['url'] }}"
                    class="{{ request()->is($link['pattern']) ? 'text-blue-800' : '' }} hover:text-blue-800 transition-colors duration-300">
                        {{ $link['label'] }}
                    </a>
                @endforeach
            </div>
            @endguest
        </nav>

        <main class="mt-10 max-w-[986px] mx-auto mb-20">
            {{ $slot }}
        </main>
    </div>
</body>
</html>