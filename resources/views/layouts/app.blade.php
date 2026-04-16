<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Happy Paws')</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=outfit:400,500,600,700,800&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-[#f6f3ee] font-['Outfit'] text-[#1f1a17] antialiased">
    <div class="min-h-screen">
        <header class="border-b border-[#e8dfd4] bg-[#f6f3ee]/95 backdrop-blur">
            <div class="mx-auto flex max-w-7xl items-center justify-between gap-4 px-5 py-4 md:px-8">
                <a href="{{ url('/') }}"
                    class="inline-flex items-center gap-2 text-lg font-extrabold tracking-tight">
                    <span
                        class="grid h-9 w-9 place-items-center rounded-full bg-[#f0822b] text-xs font-bold text-white">HP</span>
                    <span>Happy<span class="text-[#f0822b]">Paws</span></span>
                </a>

                <nav class="flex items-center gap-2">
                    <a href="{{ url('/') }}"
                        class="rounded-full px-4 py-2 text-sm font-semibold text-[#4b423c] transition hover:bg-white">Home</a>

                    @auth
                        <a href="{{ route('dashboard') }}"
                            class="rounded-full px-4 py-2 text-sm font-semibold text-[#4b423c] transition hover:bg-white">Dashboard</a>
                        <form method="POST" action="{{ route('logout') }}" data-confirm data-confirm-title="Log out?"
                            data-confirm-message="You will be signed out of your account." data-confirm-button="Log out">
                            @csrf
                            <button type="submit"
                                class="rounded-full bg-[#2f2018] px-4 py-2 text-sm font-semibold text-white transition hover:bg-[#20150f]">
                                Log out
                            </button>
                        </form>
                    @else
                        <a href="{{ route('login') }}"
                            class="rounded-full px-4 py-2 text-sm font-semibold text-[#4b423c] transition hover:bg-white">Log
                            in</a>
                        <a href="{{ route('register') }}"
                            class="rounded-full bg-[#2f2018] px-4 py-2 text-sm font-semibold text-white transition hover:bg-[#20150f]">Register</a>
                    @endauth
                </nav>
            </div>
        </header>

        @if (session('status'))
            <div class="mx-auto mt-6 max-w-7xl px-5 md:px-8">
                <div
                    class="rounded-2xl border border-[#cce4d6] bg-[#edf9f1] px-4 py-3 text-sm font-medium text-[#0f5a40]">
                    {{ session('status') }}
                </div>
            </div>
        @endif

        <main class="mx-auto max-w-7xl px-5 py-8 md:px-8 md:py-10">
            @yield('content')
        </main>
    </div>

    <div id="confirm-modal" class="fixed inset-0 z-50 hidden items-center justify-center p-4">
        <div data-confirm-backdrop class="absolute inset-0 bg-[#1f1a17]/50"></div>
        <div class="relative w-full max-w-sm rounded-2xl border border-[#e6ddd2] bg-white p-5 shadow-lg">
            <h3 id="confirm-modal-title" class="text-lg font-extrabold text-[#1f1a17]">Confirm action</h3>
            <p id="confirm-modal-message" class="mt-2 text-sm text-[#6f655d]">Are you sure you want to continue?</p>
            <div class="mt-5 flex justify-end gap-2">
                <button type="button" data-confirm-cancel
                    class="rounded-full border border-[#d9d0c5] px-4 py-2 text-sm font-semibold text-[#473e38] transition hover:bg-[#f3eee7]">
                    Cancel
                </button>
                <button type="button" data-confirm-accept
                    class="rounded-full bg-[#2f2018] px-4 py-2 text-sm font-semibold text-white transition hover:bg-[#20150f]">
                    Continue
                </button>
            </div>
        </div>
    </div>
</body>

</html>
