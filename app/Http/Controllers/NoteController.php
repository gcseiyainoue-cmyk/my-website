<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreNoteRequest;
use App\Http\Requests\UpdateNoteRequest;
use App\Models\Note;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Inertia\Inertia;

class NoteController extends Controller
{
    public function index(Request $request)
    {
        $notes = $request->user()->notes()->latest()->get();

        return Inertia::render('Notes/Index', [
            'notes' => $notes,
        ]);
    }

    public function create()
    {
        return Inertia::render('Notes/Create');
    }

    public function store(StoreNoteRequest $request)
    {
        $request->user()->notes()->create($request->validated());

        return redirect()->route('notes.index');
    }

    public function edit(Note $note)
    {
        Gate::authorize('update', $note);

        return Inertia::render('Notes/Edit', [
            'note' => $note,
        ]);
    }

    public function update(UpdateNoteRequest $request, Note $note)
    {
        Gate::authorize('update', $note);

        $note->update($request->validated());

        return redirect()->route('notes.index');
    }

    public function destroy(Note $note)
    {
        Gate::authorize('delete', $note);

        $note->delete();

        return redirect()->route('notes.index');
    }
}




