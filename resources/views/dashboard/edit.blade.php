@extends('layouts.app')

@section('title', 'Edit Pet | Happy Paws')

@section('content')
    <div class="mx-auto max-w-4xl">
        <div class="mb-6 flex flex-wrap items-center justify-between gap-4">
            <div>
                <p class="text-sm font-semibold uppercase tracking-[0.2em] text-[#f0822b]">Dashboard</p>
                <h1 class="mt-2 text-4xl font-extrabold tracking-tight">Edit {{ $pet->name }}</h1>
            </div>
            <a href="{{ route('dashboard') }}" class="rounded-full border border-[#d9d0c5] bg-white px-4 py-2 text-sm font-semibold text-[#473e38] transition hover:bg-[#f3eee7]">
                Back to dashboard
            </a>
        </div>

        <div class="rounded-[28px] border border-[#e7dfd4] bg-white p-6 shadow-sm md:p-8">
            <form method="POST" action="{{ route('pets.update', $pet) }}">
                @csrf
                @method('PUT')

                @include('dashboard.pets.form', ['pet' => $pet])

                <div class="mt-6 flex flex-wrap items-center gap-3">
                    <button type="submit" class="rounded-2xl bg-[#2f2018] px-5 py-3 text-sm font-semibold text-white transition hover:bg-[#20150f]">
                        Update pet
                    </button>
                    <a href="{{ route('dashboard') }}" class="rounded-2xl border border-[#d9d0c5] px-5 py-3 text-sm font-semibold text-[#473e38] transition hover:bg-[#f3eee7]">
                        Cancel
                    </a>
                </div>
            </form>
        </div>
    </div>
@endsection
