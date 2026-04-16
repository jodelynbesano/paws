@extends('layouts.app')

@section('title', 'Log in | Happy Paws')

@section('content')
<div class="mx-auto max-w-2xl">
    <div class="grid gap-4 overflow-hidden rounded-3xl border border-[#e7dfd4] bg-white shadow-sm lg:grid-cols-2">

        <!-- Left Info -->
        <section class="bg-[#0d4b39] px-5 py-6 text-white">
            <p class="text-xs font-semibold uppercase tracking-widest text-[#a6d4c7]">
                Welcome Back
            </p>

            <h1 class="mt-2 text-xl font-extrabold leading-tight">
                Manage pets in one place
            </h1>

            <p class="mt-2 text-xs text-[#d2e7df]">
                Sign in to access your dashboard.
            </p>

            <div class="mt-4 grid gap-2">
                <div class="rounded-xl bg-[#145842] p-3 border border-[#2a6c59]">
                    <p class="text-sm font-bold">Easy pet management</p>
                    <p class="text-xs text-[#cce4dd]">Add and update pet details anytime</p>
                </div>

                <div class="rounded-xl bg-[#145842] p-3 border border-[#2a6c59]">
                    <p class="text-sm font-bold">Stay up to date</p>
                    <p class="text-xs text-[#cce4dd]">Keep listings accurate and current</p>
                </div>
            </div>
        </section>

        <!-- Form -->
        <section class="px-5 py-6">
            <div class="max-w-sm">
                <h2 class="text-xl font-extrabold">Log in</h2>
                <p class="mt-1 text-xs text-[#70665d]">
                    Access your dashboard.
                </p>

                <form method="POST" action="{{ route('login.store') }}" class="mt-5 space-y-3">
                    @csrf

                    <div>
                        <label class="text-xs font-semibold">Email</label>
                        <input name="email" type="email" required
                            class="w-full rounded-lg border px-3 py-2 text-sm bg-[#fbf9f6] focus:ring-2 focus:ring-[#f0822b]/20">
                    </div>

                    <div>
                        <label class="text-xs font-semibold">Password</label>
                        <input name="password" type="password" required
                            class="w-full rounded-lg border px-3 py-2 text-sm bg-[#fbf9f6] focus:ring-2 focus:ring-[#f0822b]/20">
                    </div>

                    <label class="flex items-center gap-2 text-xs text-[#6c625a]">
                        <input type="checkbox" name="remember" class="h-3 w-3 rounded border-[#d4cabd] text-[#f0822b]">
                        Keep me signed in
                    </label>

                    <button type="submit"
                        class="w-full rounded-lg bg-[#2f2018] py-2 text-sm font-semibold text-white hover:bg-[#20150f]">
                        Access Dashboard
                    </button>
                </form>

                <p class="mt-3 text-xs text-[#6c625a]">
                    No account?
                    <a href="{{ route('register') }}" class="font-semibold text-[#f0822b]">Register</a>
                </p>
            </div>
        </section>

    </div>
</div>
@endsection