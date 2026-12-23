<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreNoteRequest;
use Illuminate\Http\Request;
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
}


