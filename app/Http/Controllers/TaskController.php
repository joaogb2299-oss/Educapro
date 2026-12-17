<?php

namespace App\Http\Controllers;

use App\Models\Task;
use App\Models\Subject;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TaskController extends Controller
{
    public function index(Request $request)
    {
        $tasks = Task::where('user_id', Auth::id())
            ->with('subject')
            ->when($request->priority, function ($query, $priority) {
                $query->where('priority', $priority);
            })
            ->when($request->status, function ($query, $status) {
                $query->where('status', $status);
            })
            ->latest()
            ->get();

        return view('tasks.index', compact('tasks'));
    }

    public function create()
    {
        $subjects = Subject::where('user_id', Auth::id())
            ->orderBy('name')
            ->get();

        return view('tasks.create', compact('subjects'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'subject_id' => 'nullable|exists:subjects,id',
            'title' => 'required|string|max:150',
            'description' => 'nullable|string|max:1000',
            'due_date' => 'nullable|date',
            'priority' => 'required|in:baixa,media,alta',
        ]);

        if (!empty($validated['subject_id'])) {
            Subject::where('user_id', Auth::id())
                ->findOrFail($validated['subject_id']);
        }

        $validated['user_id'] = Auth::id();

        Task::create($validated);

        return redirect()
            ->route('tasks.index')
            ->with('success', 'Tarefa cadastrada com sucesso!');
    }

    public function edit(Task $task)
    {
        abort_unless($task->user_id === Auth::id(), 403);

        $subjects = Subject::where('user_id', Auth::id())
            ->orderBy('name')
            ->get();

        return view('tasks.edit', compact('task', 'subjects'));
    }

    public function update(Request $request, Task $task)
    {
        abort_unless($task->user_id === Auth::id(), 403);

        $validated = $request->validate([
            'subject_id' => 'nullable|exists:subjects,id',
            'title' => 'required|string|max:150',
            'description' => 'nullable|string|max:1000',
            'due_date' => 'nullable|date',
            'priority' => 'required|in:baixa,media,alta',
            'status' => 'required|in:pendente,concluida',
        ]);

        if (!empty($validated['subject_id'])) {
            Subject::where('user_id', Auth::id())
                ->findOrFail($validated['subject_id']);
        }

        $task->update($validated);

        return redirect()
            ->route('tasks.index')
            ->with('success', 'Tarefa atualizada com sucesso!');
    }

    public function destroy(Task $task)
    {
        abort_unless($task->user_id === Auth::id(), 403);

        $task->delete();

        return redirect()
            ->route('tasks.index')
            ->with('success', 'Tarefa excluída com sucesso!');
    }

    public function complete(Task $task)
    {
        abort_unless($task->user_id === Auth::id(), 403);

        $task->update([
            'status' => $task->status === 'concluida'
                ? 'pendente'
                : 'concluida',
        ]);

        return back()->with('success', 'Status da tarefa atualizado!');
    }
}