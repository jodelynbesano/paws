@extends('layouts.app')

@section('title', 'Dashboard | Happy Paws')

@section('content')
    <div class="space-y-5">
        <section class="rounded-2xl border border-[#e6ddd2] bg-white p-5 shadow-sm">
            <div class="flex flex-wrap items-start justify-between gap-4">
                <div>
                    <h1 class="text-2xl font-extrabold tracking-tight">Dashboard</h1>
                    <p class="mt-1 text-sm text-[#6f655d]">Manage pet listings and adoption status.</p>
                </div>
                <div class="flex flex-wrap gap-2">
                    <a href="{{ route('pets.create') }}" class="rounded-full bg-[#2f2018] px-4 py-2 text-sm font-semibold text-white transition hover:bg-[#20150f]">
                        Add Pet
                    </a>
                    <a href="{{ url('/') }}" class="rounded-full border border-[#d9d0c5] px-4 py-2 text-sm font-semibold text-[#473e38] transition hover:bg-[#f3eee7]">
                        View Site
                    </a>
                </div>
            </div>

            <div class="mt-4 grid gap-2 sm:grid-cols-2 lg:grid-cols-4">
                <div class="rounded-xl border border-[#ece2d6] bg-[#faf5ef] px-4 py-3">
                    <p class="text-xs font-semibold uppercase tracking-wide text-[#7b6550]">Total</p>
                    <p class="mt-1 text-2xl font-extrabold">{{ $stats['total'] }}</p>
                </div>
                <div class="rounded-xl border border-[#d8e6de] bg-[#edf8f3] px-4 py-3">
                    <p class="text-xs font-semibold uppercase tracking-wide text-[#476658]">Available</p>
                    <p class="mt-1 text-2xl font-extrabold">{{ $stats['available'] }}</p>
                </div>
                <div class="rounded-xl border border-[#ecdcc6] bg-[#fff4e7] px-4 py-3">
                    <p class="text-xs font-semibold uppercase tracking-wide text-[#7b6550]">Reserved</p>
                    <p class="mt-1 text-2xl font-extrabold">{{ $stats['reserved'] }}</p>
                </div>
                <div class="rounded-xl border border-[#d7e3d0] bg-[#f1f8e8] px-4 py-3">
                    <p class="text-xs font-semibold uppercase tracking-wide text-[#4f6c43]">Adopted</p>
                    <p class="mt-1 text-2xl font-extrabold">{{ $stats['adopted'] }}</p>
                </div>
            </div>
        </section>

        <section class="overflow-hidden rounded-2xl border border-[#e6ddd2] bg-white shadow-sm">
            <div class="flex items-center justify-between gap-3 border-b border-[#efe7dc] px-5 py-4">
                <h2 class="text-xl font-extrabold tracking-tight">Pet Records</h2>
                <a href="{{ route('pets.create') }}" class="rounded-full bg-[#f0822b] px-4 py-2 text-sm font-semibold text-white transition hover:bg-[#d96f1c]">
                    New
                </a>
            </div>

            @if ($pets->count() === 0)
                <div class="px-5 py-10 text-center">
                    <p class="text-xl font-extrabold">No pets yet.</p>
                    <p class="mt-1 text-sm text-[#6f655d]">Create your first listing.</p>
                </div>
            @else
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-[#efe7dc] text-sm">
                        <thead class="bg-[#fbf8f4] text-left text-xs font-semibold uppercase tracking-wide text-[#5a5149]">
                            <tr>
                                <th class="px-5 py-3">Pet</th>
                                <th class="px-5 py-3">Species</th>
                                <th class="px-5 py-3">Age</th>
                                <th class="px-5 py-3">Status</th>
                                <th class="px-5 py-3 text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#f1e9df]">
                            @foreach ($pets as $pet)
                                <tr>
                                    <td class="px-5 py-4">
                                        <div class="flex items-center gap-3">
                                            <div class="h-11 w-11 overflow-hidden rounded-lg bg-[#efe6db]">
                                                @if ($pet->image_url)
                                                    <img src="{{ $pet->image_url }}" alt="{{ $pet->name }}" class="h-full w-full object-cover">
                                                @else
                                                    <div class="grid h-full w-full place-items-center text-[10px] font-bold text-[#7f7267]">N/A</div>
                                                @endif
                                            </div>
                                            <div>
                                                <p class="font-semibold text-[#211b18]">{{ $pet->name }}</p>
                                                <p class="text-xs text-[#6f655d]">{{ $pet->breed ?: 'Breed not specified' }}</p>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-5 py-4 text-[#3f3732]">{{ $pet->species }}</td>
                                    <td class="px-5 py-4 text-[#5e544d]">{{ $pet->age }} yrs</td>
                                    <td class="px-5 py-4">
                                        <span @class([
                                            'rounded-full px-2.5 py-1 text-xs font-semibold',
                                            'bg-[#e8f6ef] text-[#0f6a4a]' => $pet->adoption_status === 'Available',
                                            'bg-[#fff4e7] text-[#b76820]' => $pet->adoption_status === 'Reserved',
                                            'bg-[#eef3db] text-[#58722b]' => $pet->adoption_status === 'Adopted',
                                        ])>
                                            {{ $pet->adoption_status }}
                                        </span>
                                    </td>
                                    <td class="px-5 py-4">
                                        <div class="flex justify-end gap-2">
                                            <a href="{{ route('pets.edit', $pet) }}" class="rounded-full border border-[#d9d0c5] px-3 py-1.5 text-xs font-semibold text-[#473e38] transition hover:bg-[#f3eee7]">
                                                Edit
                                            </a>
                                            <form method="POST" action="{{ route('pets.destroy', $pet) }}" data-confirm data-confirm-title="Delete pet record?" data-confirm-message="This will permanently delete {{ $pet->name }}." data-confirm-button="Delete">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="rounded-full bg-[#2f2018] px-3 py-1.5 text-xs font-semibold text-white transition hover:bg-[#20150f]">
                                                    Delete
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="border-t border-[#efe7dc] px-5 py-3">
                    {{ $pets->links() }}
                </div>
            @endif
        </section>
    </div>
@endsection
