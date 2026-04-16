<?php

namespace App\Http\Controllers;

use App\Models\Pet;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PetController extends Controller
{
    public function index(): View
    {
        $pets = Pet::latest()->paginate(8);

        $stats = [
            'total' => Pet::count(),
            'available' => Pet::where('adoption_status', 'Available')->count(),
            'reserved' => Pet::where('adoption_status', 'Reserved')->count(),
            'adopted' => Pet::where('adoption_status', 'Adopted')->count(),
        ];

        return view('dashboard.index', compact('pets', 'stats'));
    }

    public function create(): View
    {
        return view('dashboard.create');
    }

    public function store(Request $request): RedirectResponse
    {
        Pet::create($this->validatedData($request));

        return redirect()->route('dashboard')
            ->with('status', 'Pet record created.');
    }

    public function edit(Pet $pet): View
    {
        return view('dashboard.edit', compact('pet'));
    }

    public function update(Request $request, Pet $pet): RedirectResponse
    {
        $pet->update($this->validatedData($request));

        return redirect()->route('dashboard')
            ->with('status', 'Pet record updated.');
    }

    public function destroy(Pet $pet): RedirectResponse
    {
        $pet->delete();

        return redirect()->route('dashboard')
            ->with('status', 'Pet record deleted.');
    }

    /**
     * Keep CRUD validation in one place so the create and edit flows stay aligned.
     *
     * @return array<string, mixed>
     */
    protected function validatedData(Request $request): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'species' => ['required', 'string', 'max:255'],
            'breed' => ['nullable', 'string', 'max:255'],
            'age' => ['required', 'integer', 'min:0', 'max:40'],
            'health_status' => ['required', 'string', 'max:255'],
            'adoption_status' => ['required', 'string', 'max:255'],
            'image_url' => ['nullable', 'url', 'max:2048'],
            'description' => ['nullable', 'string', 'max:2000'],
        ]);
    }
}
