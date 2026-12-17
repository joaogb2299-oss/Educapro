<?php

namespace App\Http\Controllers;

use App\Models\Subject;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SubjectController extends Controller
{
    public function index()
    {
        $subjects = Subject::where('user_id', Auth::id())
            ->latest()
            ->get();

        return view('subjects.index', compact('subjects'));
    }

    public function create()
    {
        return view('subjects.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'description' => 'nullable|string|max:1000',
            'color' => 'required|string|max:7',
        ]);

        $validated['user_id'] = Auth::id();

        Subject::create($validated);

        return redirect()
            ->route('subjects.index')
            ->with('success', 'Matéria cadastrada com sucesso!');
    }

    public function edit(Subject $subject)
    {
        abort_unless($subject->user_id === Auth::id(), 403);

        return view('subjects.edit', compact('subject'));
    }

    public function update(Request $request, Subject $subject)
    {
        abort_unless($subject->user_id === Auth::id(), 403);

        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'description' => 'nullable|string|max:1000',
            'color' => 'required|string|max:7',
        ]);

        $subject->update($validated);

        return redirect()
            ->route('subjects.index')
            ->with('success', 'Matéria atualizada com sucesso!');
    }

    public function destroy(Subject $subject)
    {
        abort_unless($subject->user_id === Auth::id(), 403);

        $subject->delete();

        return redirect()
            ->route('subjects.index')
            ->with('success', 'Matéria excluída com sucesso!');
    }
}