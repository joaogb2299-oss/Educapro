<x-app-layout>
    <div class="min-h-screen bg-[#f7f8f2]">

        {{-- Cabeçalho --}}
        <div class="bg-white border-b border-[#e8ede5]">
            <div class="max-w-7xl mx-auto px-6 py-8">
                <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-5">
                    <div>
                        <p class="text-sm font-semibold text-[#78916c] mb-2">
                            ORGANIZAÇÃO E PLANEJAMENTO
                        </p>

                        <h1 class="text-3xl font-bold text-[#263b2b]">
                            Calendário de estudos
                        </h1>

                        <p class="text-[#788477] mt-2">
                            Visualize suas tarefas e organize melhor sua rotina.
                        </p>
                    </div>

                    <a href="{{ route('tasks.create') }}"
                       class="inline-flex items-center justify-center px-6 py-3 rounded-xl bg-[#456b43] text-white font-semibold hover:bg-[#365735] transition">
                        + Nova tarefa
                    </a>
                </div>
            </div>
        </div>

        <div class="max-w-7xl mx-auto px-6 py-8">

            {{-- Navegação do mês --}}
            <div class="bg-white rounded-2xl border border-[#e8ede5] p-5 mb-6 shadow-sm">
                <div class="flex items-center justify-between gap-4">

                    <a href="{{ route('calendar.index', ['month' => $previousMonth]) }}"
                       class="w-11 h-11 flex items-center justify-center rounded-xl bg-[#f1f5ed] text-[#456b43] hover:bg-[#e5eddf] transition text-xl font-bold">
                        ‹
                    </a>

                    <div class="text-center">
                        <h2 class="text-xl md:text-2xl font-bold text-[#263b2b] capitalize">
                            {{ $date->locale('pt_BR')->translatedFormat('F Y') }}
                        </h2>

                        <p class="text-sm text-[#879184] mt-1">
                            {{ $tasks->flatten()->count() }} tarefa(s) neste mês
                        </p>
                    </div>

                    <a href="{{ route('calendar.index', ['month' => $nextMonth]) }}"
                       class="w-11 h-11 flex items-center justify-center rounded-xl bg-[#f1f5ed] text-[#456b43] hover:bg-[#e5eddf] transition text-xl font-bold">
                        ›
                    </a>

                </div>

                <div class="text-center mt-4">
                    <a href="{{ route('calendar.index') }}"
                       class="text-sm font-semibold text-[#557b50] hover:underline">
                        Voltar para o mês atual
                    </a>
                </div>
            </div>

            {{-- Legenda --}}
            <div class="flex flex-wrap gap-5 mb-5 text-sm text-[#657261]">
                <div class="flex items-center gap-2">
                    <span class="w-3 h-3 rounded-full bg-[#e5a34b]"></span>
                    Pendentes
                </div>

                <div class="flex items-center gap-2">
                    <span class="w-3 h-3 rounded-full bg-[#6b9b69]"></span>
                    Concluídas
                </div>
            </div>

            {{-- Calendário --}}
            <div class="bg-white rounded-2xl border border-[#e8ede5] shadow-sm overflow-hidden">

                {{-- Dias da semana --}}
                <div class="grid grid-cols-7 bg-[#f3f6ef] border-b border-[#e8ede5]">
                    @foreach (['Dom', 'Seg', 'Ter', 'Qua', 'Qui', 'Sex', 'Sáb'] as $weekday)
                        <div class="py-4 text-center text-xs md:text-sm font-bold text-[#64745e]">
                            {{ $weekday }}
                        </div>
                    @endforeach
                </div>

                {{-- Dias do mês --}}
                <div class="grid grid-cols-7">

                    @for ($i = 0; $i < $firstWeekday; $i++)
                        <div class="min-h-28 md:min-h-36 border-b border-r border-[#edf0e9] bg-[#fafbf8]"></div>
                    @endfor

                    @for ($day = 1; $day <= $daysInMonth; $day++)

                        @php
                            $dayTasks = $tasks->get($day, collect());

                            $isToday = $date->format('Y-m') === now()->format('Y-m')
                                && $day === now()->day;
                        @endphp

                        <div class="min-h-28 md:min-h-36 p-2 border-b border-r border-[#edf0e9] hover:bg-[#fafcf8] transition">

                            <div class="flex justify-between items-center mb-2">
                                <span class="w-8 h-8 flex items-center justify-center rounded-full text-sm font-semibold
                                    {{ $isToday ? 'bg-[#456b43] text-white' : 'text-[#52614e]' }}">
                                    {{ $day }}
                                </span>

                                @if ($dayTasks->count() > 0)
                                    <span class="text-[10px] text-[#899586]">
                                        {{ $dayTasks->count() }} tarefa(s)
                                    </span>
                                @endif
                            </div>

                            <div class="space-y-1.5">
                                @foreach ($dayTasks->take(3) as $task)
                                    <a href="{{ route('tasks.edit', $task) }}"
                                       title="{{ $task->title }}"
                                       class="block rounded-lg px-2 py-1.5 text-[10px] md:text-xs font-medium truncate transition
                                       {{ $task->status === 'concluida'
                                            ? 'bg-[#e4f1e2] text-[#477346]'
                                            : 'bg-[#fff0d9] text-[#a46a20]' }}">
                                        {{ $task->title }}
                                    </a>
                                @endforeach

                                @if ($dayTasks->count() > 3)
                                    <p class="text-[10px] text-[#788477] px-1">
                                        + {{ $dayTasks->count() - 3 }} mais
                                    </p>
                                @endif
                            </div>

                        </div>
                    @endfor

                    @php
                        $remainingCells = (7 - (($firstWeekday + $daysInMonth) % 7)) % 7;
                    @endphp

                    @for ($i = 0; $i < $remainingCells; $i++)
                        <div class="min-h-28 md:min-h-36 border-b border-r border-[#edf0e9] bg-[#fafbf8]"></div>
                    @endfor

                </div>
            </div>

            {{-- Resumo --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5 mt-6">

                <div class="bg-white rounded-2xl border border-[#e8ede5] p-5 shadow-sm">
                    <div class="flex items-center gap-3">
                        <div class="w-11 h-11 rounded-xl bg-[#fff0d9] flex items-center justify-center text-xl">
                            📝
                        </div>

                        <div>
                            <p class="text-sm text-[#879184]">Tarefas pendentes</p>
                            <p class="text-2xl font-bold text-[#a46a20]">
                                {{ $tasks->flatten()->where('status', 'pendente')->count() }}
                            </p>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-2xl border border-[#e8ede5] p-5 shadow-sm">
                    <div class="flex items-center gap-3">
                        <div class="w-11 h-11 rounded-xl bg-[#e4f1e2] flex items-center justify-center text-xl">
                            ✓
                        </div>

                        <div>
                            <p class="text-sm text-[#879184]">Tarefas concluídas</p>
                            <p class="text-2xl font-bold text-[#477346]">
                                {{ $tasks->flatten()->where('status', 'concluida')->count() }}
                            </p>
                        </div>
                    </div>
                </div>

            </div>

            {{-- Atalho --}}
            <div class="mt-6 text-center">
                <a href="{{ route('tasks.index') }}"
                   class="text-sm font-semibold text-[#557b50] hover:underline">
                    Ver todas as minhas tarefas →
                </a>
            </div>

        </div>
    </div>
</x-app-layout>

