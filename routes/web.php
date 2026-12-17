<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SubjectController;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\NoteController;
use App\Models\Task;
use App\Models\Note;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CalendarController;
Route::get('/', function () {
    return view('welcome');
});
// Calendário de estudos
Route::get('/calendar', [CalendarController::class, 'index'])
    ->name('calendar.index');
// Painel inteligente
Route::get('/dashboard', function () {

    $userId = Auth::id();

    // Tarefas
    $totalTasks = Task::where('user_id', $userId)->count();

    $pendingTasks = Task::where('user_id', $userId)
        ->where('status', 'pendente')
        ->count();

    $completedTasks = Task::where('user_id', $userId)
        ->where('status', 'concluida')
        ->count();

    $overdueTasks = Task::where('user_id', $userId)
        ->where('status', 'pendente')
        ->whereNotNull('due_date')
        ->whereDate('due_date', '<', now()->toDateString())
        ->count();

    $upcomingTasks = Task::where('user_id', $userId)
        ->where('status', 'pendente')
        ->whereNotNull('due_date')
        ->whereDate('due_date', '>=', now()->toDateString())
        ->with('subject')
        ->orderBy('due_date')
        ->limit(5)
        ->get();

    // Progresso
    $progress = $totalTasks > 0
        ? round(($completedTasks / $totalTasks) * 100)
        : 0;

    // Anotações
    $totalNotes = Note::where('user_id', $userId)->count();

    $recentNotes = Note::where('user_id', $userId)
        ->with('subject')
        ->latest()
        ->limit(3)
        ->get();

    return view('dashboard', compact(
        'totalTasks',
        'pendingTasks',
        'completedTasks',
        'overdueTasks',
        'progress',
        'upcomingTasks',
        'totalNotes',
        'recentNotes'
    ));

})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {

    // Perfil
    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');

    // Matérias
    Route::resource('subjects', SubjectController::class)
        ->except(['show']);

    // Tarefas
    Route::resource('tasks', TaskController::class)
        ->except(['show']);

    Route::patch('/tasks/{task}/complete', [TaskController::class, 'complete'])
        ->name('tasks.complete');

    // Anotações
    Route::resource('notes', NoteController::class)
        ->except(['show']);
});

require __DIR__.'/auth.php';
