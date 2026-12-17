<?php

namespace App\Http\Controllers;

use App\Models\Note;
use App\Models\Subject;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class NoteController extends Controller
{
    public function index()
    {
        $notes = Note::where('user_id', Auth::id())
            ->with('subject')
            ->latest()
            ->get();

        return view('notes.index', compact('notes'));
    }

    public function create()
    {
        $subjects = Subject::where('user_id', Auth::id())
            ->orderBy('name')
            ->get();

        return view('notes.create', compact('subjects'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'subject_id' => 'nullable|exists:subjects,id',
            'title' => 'required|string|max:150',
            'content' => 'required|string',
        ]);

        if (!empty($validated['subject_id'])) {
            Subject::where('user_id', Auth::id())
                ->findOrFail($validated['subject_id']);
        }

        $validated['user_id'] = Auth::id();

        Note::create($validated);

        return redirect()
            ->route('notes.index')
            ->with('success', 'Anotação cadastrada com sucesso!');
    }

    public function edit(Note $note)
    {
        abort_unless($note->user_id === Auth::id(), 403);

        $subjects = Subject::where('user_id', Auth::id())
            ->orderBy('name')
            ->get();

        return view('notes.edit', compact('note', 'subjects'));
    }

    public function update(Request $request, Note $note)
    {
        abort_unless($note->user_id === Auth::id(), 403);

        $validated = $request->validate([
            'subject_id' => 'nullable|exists:subjects,id',
            'title' => 'required|string|max:150',
            'content' => 'required|string',
        ]);

        if (!empty($validated['subject_id'])) {
            Subject::where('user_id', Auth::id())
                ->findOrFail($validated['subject_id']);
        }

        $note->update($validated);

        return redirect()
            ->route('notes.index')
            ->with('success', 'Anotação atualizada com sucesso!');
    }

    public function destroy(Note $note)
    {
        abort_unless($note->user_id === Auth::id(), 403);

        $note->delete();

        return redirect()
            ->route('notes.index')
            ->with('success', 'Anotação excluída com sucesso!');
    }
}