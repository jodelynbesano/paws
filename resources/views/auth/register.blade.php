@extends('layouts.app')

@section('title', 'Register | Happy Paws')

@section('content')
<div class="mx-auto max-w-2xl">
    <div class="grid gap-4 overflow-hidden rounded-3xl border border-[#e7dfd4] bg-white shadow-sm lg:grid-cols-2">
        
        <!-- Form -->
        <section class="px-5 py-6">
            <div class="max-w-sm">
                <h1 class="text-xl font-extrabold">Create an account</h1>
                <p class="mt-1 text-xs text-[#70665d]">
                    Set up your admin account.
                </p>

                <form method="POST" action="{{ route('register.store') }}" class="mt-5 space-y-3">
                    @csrf

                    @if ($errors->any())
                        <div class="rounded-lg border border-red-200 bg-red-50 px-3 py-2 text-xs text-red-700">
                            <ul class="list-disc pl-4">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <div>
                        <label for="name" class="mb-1 block text-xs font-semibold">Full name</label>
                        <input id="name" name="name" type="text" value="{{ old('name') }}" required autocomplete="name"
                            class="w-full rounded-lg border border-[#ddd4c8] bg-[#fbf9f6] px-3 py-2 text-sm transition focus:border-[#f0822b] focus:outline-none focus:ring-2 focus:ring-[#f0822b]/20">
                        @error('name')
                            <p class="mt-1 text-xs font-medium text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="email" class="mb-1 block text-xs font-semibold">Email</label>
                        <input id="email" name="email" type="email" value="{{ old('email') }}" required autocomplete="email"
                            class="w-full rounded-lg border border-[#ddd4c8] bg-[#fbf9f6] px-3 py-2 text-sm transition focus:border-[#f0822b] focus:outline-none focus:ring-2 focus:ring-[#f0822b]/20">
                        @error('email')
                            <p class="mt-1 text-xs font-medium text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="password" class="mb-1 block text-xs font-semibold">Password</label>
                        <input id="password" name="password" type="password" required autocomplete="new-password"
                            class="w-full rounded-lg border border-[#ddd4c8] bg-[#fbf9f6] px-3 py-2 text-sm transition focus:border-[#f0822b] focus:outline-none focus:ring-2 focus:ring-[#f0822b]/20">
                        @error('password')
                            <p class="mt-1 text-xs font-medium text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="password_confirmation" class="mb-1 block text-xs font-semibold">Confirm password</label>
                        <input id="password_confirmation" name="password_confirmation" type="password" required autocomplete="new-password"
                            class="w-full rounded-lg border border-[#ddd4c8] bg-[#fbf9f6] px-3 py-2 text-sm transition focus:border-[#f0822b] focus:outline-none focus:ring-2 focus:ring-[#f0822b]/20">
                    </div>

                    <button type="submit"
                        class="w-full rounded-lg bg-[#2f2018] py-2 text-sm font-semibold text-white hover:bg-[#20150f]">
                        Create Account
                    </button>
                </form>

                <p class="mt-3 text-xs text-[#6c625a]">
                    Already registered?
                    <a href="{{ route('login') }}" class="font-semibold text-[#f0822b]">Login</a>
                </p>
            </div>
        </section>

        <!-- Info -->
        <section class="bg-[#fff5eb] px-5 py-6">
            <h2 class="text-xl font-extrabold leading-tight">
                Manage adoptable pets easily
            </h2>

            <div class="mt-4 space-y-2">
                <div class="rounded-xl bg-white p-3 border">
                    <p class="text-sm font-bold">Pet records</p>
                    <p class="text-xs text-[#6c625a]">Track details easily</p>
                </div>

                <div class="rounded-xl bg-white p-3 border">
                    <p class="text-sm font-bold">Fast updates</p>
                    <p class="text-xs text-[#6c625a]">Quick edit workflow</p>
                </div>

                <div class="rounded-xl bg-white p-3 border">
                    <p class="text-sm font-bold">Dashboard view</p>
                    <p class="text-xs text-[#6c625a]">See everything at once</p>
                </div>
            </div>
        </section>

    </div>
</div>
@endsection
