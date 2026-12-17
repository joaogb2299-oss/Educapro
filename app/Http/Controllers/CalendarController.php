<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class CalendarController extends Controller
{
    public function index(Request $request)
    {
        $month = $request->query('month', now()->format('Y-m'));

        try {
            $date = Carbon::createFromFormat('!Y-m', $month);
            
            if (!$date || $date->format('Y-m') !== $month) {
                $date = now()->startOfMonth();
            }
        } catch (\Exception $e) {
            $date = now()->startOfMonth();
        }

        $startOfMonth = $date->copy()->startOfMonth();
        $endOfMonth = $date->copy()->endOfMonth();

        $tasks = Task::where('user_id', Auth::id())
            ->whereNotNull('due_date')
            ->whereBetween('due_date', [
                $startOfMonth->toDateString(),
                $endOfMonth->toDateString()
            ])
            ->with('subject')
            ->orderBy('due_date')
            ->get()
            ->groupBy(function ($task) {
                return Carbon::parse($task->due_date)->day;
            });

        $previousMonth = $date->copy()->subMonth()->format('Y-m');
        $nextMonth = $date->copy()->addMonth()->format('Y-m');

        $firstWeekday = $startOfMonth->dayOfWeek;
        $daysInMonth = $date->daysInMonth;

        return view('calendar.index', compact(
            'date',
            'tasks',
            'previousMonth',
            'nextMonth',
            'firstWeekday',
            'daysInMonth'
        ));
    }
}
