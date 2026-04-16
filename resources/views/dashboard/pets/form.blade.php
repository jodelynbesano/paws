@php
    $pet = $pet ?? null;
@endphp

<div class="grid gap-5 md:grid-cols-2">
    <div>
        <label for="name" class="mb-2 block text-sm font-semibold text-[#4d443d]">Pet name</label>
        <input
            id="name"
            name="name"
            type="text"
            value="{{ old('name', $pet?->name) }}"
            required
            class="w-full rounded-2xl border border-[#ddd4c8] bg-[#fbf9f6] px-4 py-3 text-sm outline-none transition focus:border-[#f0822b] focus:ring-2 focus:ring-[#f0822b]/20"
        >
        @error('name')
            <p class="mt-2 text-sm font-medium text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="species" class="mb-2 block text-sm font-semibold text-[#4d443d]">Species</label>
        <input
            id="species"
            name="species"
            type="text"
            value="{{ old('species', $pet?->species) }}"
            placeholder="Dog, Cat, Rabbit..."
            required
            class="w-full rounded-2xl border border-[#ddd4c8] bg-[#fbf9f6] px-4 py-3 text-sm outline-none transition focus:border-[#f0822b] focus:ring-2 focus:ring-[#f0822b]/20"
        >
        @error('species')
            <p class="mt-2 text-sm font-medium text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="breed" class="mb-2 block text-sm font-semibold text-[#4d443d]">Breed</label>
        <input
            id="breed"
            name="breed"
            type="text"
            value="{{ old('breed', $pet?->breed) }}"
            class="w-full rounded-2xl border border-[#ddd4c8] bg-[#fbf9f6] px-4 py-3 text-sm outline-none transition focus:border-[#f0822b] focus:ring-2 focus:ring-[#f0822b]/20"
        >
        @error('breed')
            <p class="mt-2 text-sm font-medium text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="age" class="mb-2 block text-sm font-semibold text-[#4d443d]">Age</label>
        <input
            id="age"
            name="age"
            type="number"
            min="0"
            max="40"
            value="{{ old('age', $pet?->age ?? 0) }}"
            required
            class="w-full rounded-2xl border border-[#ddd4c8] bg-[#fbf9f6] px-4 py-3 text-sm outline-none transition focus:border-[#f0822b] focus:ring-2 focus:ring-[#f0822b]/20"
        >
        @error('age')
            <p class="mt-2 text-sm font-medium text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="health_status" class="mb-2 block text-sm font-semibold text-[#4d443d]">Health status</label>
        <select
            id="health_status"
            name="health_status"
            class="w-full rounded-2xl border border-[#ddd4c8] bg-[#fbf9f6] px-4 py-3 text-sm outline-none transition focus:border-[#f0822b] focus:ring-2 focus:ring-[#f0822b]/20"
        >
            @foreach (['Healthy', 'Needs Observation', 'Special Care'] as $option)
                <option value="{{ $option }}" @selected(old('health_status', $pet?->health_status ?? 'Healthy') === $option)>{{ $option }}</option>
            @endforeach
        </select>
        @error('health_status')
            <p class="mt-2 text-sm font-medium text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="adoption_status" class="mb-2 block text-sm font-semibold text-[#4d443d]">Adoption status</label>
        <select
            id="adoption_status"
            name="adoption_status"
            class="w-full rounded-2xl border border-[#ddd4c8] bg-[#fbf9f6] px-4 py-3 text-sm outline-none transition focus:border-[#f0822b] focus:ring-2 focus:ring-[#f0822b]/20"
        >
            @foreach (['Available', 'Reserved', 'Adopted'] as $option)
                <option value="{{ $option }}" @selected(old('adoption_status', $pet?->adoption_status ?? 'Available') === $option)>{{ $option }}</option>
            @endforeach
        </select>
        @error('adoption_status')
            <p class="mt-2 text-sm font-medium text-red-600">{{ $message }}</p>
        @enderror
    </div>
</div>

<div class="mt-5">
    <label for="image_url" class="mb-2 block text-sm font-semibold text-[#4d443d]">Image URL</label>
    <input
        id="image_url"
        name="image_url"
        type="url"
        value="{{ old('image_url', $pet?->image_url) }}"
        placeholder="https://example.com/pet-photo.jpg"
        class="w-full rounded-2xl border border-[#ddd4c8] bg-[#fbf9f6] px-4 py-3 text-sm outline-none transition focus:border-[#f0822b] focus:ring-2 focus:ring-[#f0822b]/20"
    >
    @error('image_url')
        <p class="mt-2 text-sm font-medium text-red-600">{{ $message }}</p>
    @enderror
</div>

<div class="mt-5">
    <label for="description" class="mb-2 block text-sm font-semibold text-[#4d443d]">Description</label>
    <textarea
        id="description"
        name="description"
        rows="5"
        class="w-full rounded-2xl border border-[#ddd4c8] bg-[#fbf9f6] px-4 py-3 text-sm outline-none transition focus:border-[#f0822b] focus:ring-2 focus:ring-[#f0822b]/20"
    >{{ old('description', $pet?->description) }}</textarea>
    @error('description')
        <p class="mt-2 text-sm font-medium text-red-600">{{ $message }}</p>
    @enderror
</div>
