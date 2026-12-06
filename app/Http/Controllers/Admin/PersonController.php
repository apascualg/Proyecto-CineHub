<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StorePersonRequest;
use App\Models\Person;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PersonController extends Controller
{
    public function index(Request $request): View
    {
        $validated = $request->validate([
            'name' => ['nullable', 'string', 'max:255'],
        ]);
        $search = trim($validated['name'] ?? '');

        return view('admin.people.index', [
            'search' => $search,
            'people' => Person::withCount('credits')
                ->when($search !== '', fn ($query) => $query->where('name', 'like', '%' . $search . '%'))
                ->orderBy('name')
                ->paginate(15)
                ->withQueryString(),
        ]);
    }

    public function create(): View
    {
        return view('admin.people.create');
    }

    public function store(StorePersonRequest $request): RedirectResponse
    {
        Person::create($request->validated());

        return redirect()->route('admin.people.index')->with('status', 'Persona creada correctamente.');
    }

    public function edit(Person $person): View
    {
        return view('admin.people.edit', compact('person'));
    }

    public function update(StorePersonRequest $request, Person $person): RedirectResponse
    {
        $person->update($request->validated());

        return redirect()->route('admin.people.index')->with('status', 'Persona actualizada correctamente.');
    }

    public function destroy(Person $person): RedirectResponse
    {
        $person->delete();

        return redirect()->route('admin.people.index')->with('status', 'Persona eliminada correctamente.');
    }
}
