<?php

namespace App\Http\Controllers;

use App\Models\Chirp;
use Illuminate\Http\Request;

class ChirpController extends Controller
{
    public function index(Request $request)
    {
        $query = Chirp::with(['user', 'likes'])->latest();

        if ($request->has('search') && !empty($request->search)) {
            $query->where('message', 'like', '%' . $request->search . '%');
        }

        $chirps = $query->paginate(10);

        return view('chirps.index', compact('chirps'));
    }

    public function create()
    {
        return view('chirps.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'message' => 'required|string|max:255',
        ]);

        $request->user()->chirps()->create($validated);

        return redirect()->route('chirps.index')
            ->with('status', 'Chirp criado com sucesso!');
    }

    public function edit(Chirp $chirp)
    {
        $this->authorize('update', $chirp);

        return view('chirps.edit', compact('chirp'));
    }

    public function update(Request $request, Chirp $chirp)
    {
        $this->authorize('update', $chirp);

        $validated = $request->validate([
            'message' => 'required|string|max:255',
        ]);

        $chirp->update($validated);

        return redirect()->route('chirps.index')
            ->with('status', 'Chirp atualizado com sucesso!');
    }

    public function destroy(Chirp $chirp)
    {
        $this->authorize('delete', $chirp);

        $chirp->delete();

        return redirect()->route('chirps.index')
            ->with('status', 'Chirp deletado com sucesso!');
    }
}
