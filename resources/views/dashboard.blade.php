\<x-app-layout>     \<div class="min-h-screen bg-[#f7f8f2]">

```
    {{-- Cabeçalho --}}
    <div class="bg-white border-b border-[#e8ede5]">
        <div class="max-w-7xl mx-auto px-6 py-8">
            <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-5">
                <div>
                    <p class="text-sm font-bold tracking-widest text-[#e98b50] uppercase">
                        Seu espaço de aprendizagem
                    </p>

                    <h1 class="text-3xl md:text-4xl font-extrabold text-[#174d38] mt-2">
                        Olá, {{ explode(' ', Auth::user()->name)[0] }}! 👋
                    </h1>

                    <p class="text-gray-500 mt-2">
                        Organize sua rotina e avance nos seus objetivos.
                    </p>
                </div>

                <a href="{{ route('subjects.create') }}"
                   class="inline-flex items-center justify-center gap-2 rounded-xl bg-[#174d38] px-6 py-3 font-bold text-white shadow-lg hover:bg-[#103c2c] transition">
                    <span class="text-xl">+</span>
                    Adicionar matéria
                </a>
            </div>
        </div>
    </div>

    {{-- Conteúdo principal --}}
    <main class="max-w-7xl mx-auto px-6 py-10">

        {{-- Mensagem de boas-vindas --}}
        <section class="relative overflow-hidden rounded-3xl bg-[#174d38] p-8 md:p-10 text-white shadow-xl">
            <div class="relative z-10 max-w-2xl">
                <span class="inline-block rounded-full bg-[#dff3a5] px-4 py-2 text-xs font-extrabold uppercase tracking-wide text-[#174d38]">
                    ✦ Seu futuro começa agora
                </span>

                <h2 class="mt-5 text-3xl md:text-4xl font-extrabold leading-tight">
                    Pequenos passos,<br>
                    grandes conquistas.
                </h2>

                <p class="mt-4 max-w-lg text-sm md:text-base leading-relaxed text-green-100">
                    Tenha suas matérias e atividades organizadas em um só lugar.
                    Planeje seus estudos e acompanhe sua evolução.
                </p>

                <a href="{{ route('subjects.index') }}"
                   class="mt-7 inline-flex rounded-xl bg-[#e98b50] px-6 py-3 font-bold text-white hover:bg-[#d9783d] transition">
                    Ver minhas matérias →
                </a>
            </div>

            <div class="absolute -right-10 -bottom-24 h-72 w-72 rounded-full bg-[#2b7552] opacity-50"></div>
            <div class="absolute right-20 top-8 text-7xl opacity-20">📚</div>
        </section>

        {{-- Indicadores --}}
        <section class="mt-9">
            <div class="mb-5">
                <h2 class="text-xl font-extrabold text-[#174d38]">
                    Resumo dos estudos
                </h2>
                <p class="mt-1 text-sm text-gray-500">
                    Uma visão rápida da sua organização.
                </p>
            </div>

            <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-3">

                {{-- Matérias --}}
                <div class="rounded-2xl border border-[#e8ede5] bg-white p-6 shadow-sm transition hover:-translate-y-1 hover:shadow-lg">
                    <div class="flex items-center justify-between">
                        <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-[#e8f3df] text-2xl">
                            📚
                        </div>
                        <span class="text-xs font-bold text-[#4d875d]">ORGANIZAÇÃO</span>
                    </div>

                    <h3 class="mt-5 text-lg font-bold text-gray-700">
                        Minhas matérias
                    </h3>

                    <p class="mt-2 text-sm text-gray-500">
                        Cadastre e organize suas disciplinas.
                    </p>

                    <a href="{{ route('subjects.index') }}"
                       class="mt-5 inline-block text-sm font-bold text-[#174d38] hover:text-[#e98b50]">
                        Acessar matérias →
                    </a>
                </div>

                {{-- Tarefas --}}
                <div class="rounded-2xl border border-[#e8ede5] bg-white p-6 shadow-sm transition hover:-translate-y-1 hover:shadow-lg">
                    <div class="flex items-center justify-between">
                        <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-[#fff0e5] text-2xl">
                            📝
                        </div>
                        <span class="text-xs font-bold text-[#d9783d]">PLANEJAMENTO</span>
                    </div>

                    <h3 class="mt-5 text-lg font-bold text-gray-700">
                        Minhas tarefas
                    </h3>

                    <p class="mt-2 text-sm text-gray-500">
                        Você possui {{ $totalTasks }} tarefa(s) cadastrada(s).
                    </p>

                    <p class="mt-2 text-sm text-gray-500">
                        {{ $pendingTasks }} pendente(s) e {{ $completedTasks }} concluída(s).
                    </p>

                    <a href="{{ route('tasks.index') }}"
                       class="mt-5 inline-block text-sm font-bold text-[#174d38] hover:text-[#e98b50]">
                        Acessar tarefas →
                    </a>
                </div>

                {{-- Progresso --}}
                <div class="rounded-2xl border border-[#e8ede5] bg-white p-6 shadow-sm transition hover:-translate-y-1 hover:shadow-lg">
                    <div class="flex items-center justify-between">
                        <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-[#e9efff] text-2xl">
                            🎯
                        </div>
                        <span class="text-xs font-bold text-blue-600">EVOLUÇÃO</span>
                    </div>

                    <h3 class="mt-5 text-lg font-bold text-gray-700">
                        Meu progresso
                    </h3>

                    <p class="mt-2 text-sm text-gray-500">
                        Você concluiu {{ $progress }}% das suas tarefas.
                    </p>

                    <div class="mt-5 h-3 w-full overflow-hidden rounded-full bg-gray-100">
                        <div class="h-full rounded-full bg-[#4d875d] transition-all duration-500"
                             style="width: {{ $progress }}%">
                        </div>
                    </div>

                    <p class="mt-2 text-xs font-bold text-[#4d875d]">
                        {{ $completedTasks }} de {{ $totalTasks }} concluída(s)
                    </p>
                </div>

            </div>
        </section>

        {{-- Área inferior --}}
        <section class="mt-9 grid grid-cols-1 gap-6 lg:grid-cols-3">

            {{-- Agenda inteligente --}}
            <div class="rounded-2xl border border-[#e8ede5] bg-white p-7 shadow-sm lg:col-span-2">

                <div class="flex items-center justify-between gap-3">
                    <div>
                        <h2 class="text-xl font-extrabold text-[#174d38]">
                            Minha rotina de estudos
                        </h2>

                        <p class="mt-1 text-sm text-gray-500">
                            Acompanhe suas próximas atividades.
                        </p>
                    </div>

                    <span class="text-3xl">📖</span>
                </div>

                {{-- Aviso de tarefas atrasadas --}}
                @if ($overdueTasks > 0)
                    <div class="mt-6 rounded-xl border border-orange-200 bg-orange-50 p-4">
                        <p class="text-sm font-bold text-[#d9783d]">
                            ⚠️ Atenção! Você possui {{ $overdueTasks }}
                            tarefa(s) atrasada(s).
                        </p>
                    </div>
                @endif

                {{-- Lista de próximas tarefas --}}
                <div class="mt-6 space-y-3">

                    @forelse ($upcomingTasks as $task)

                        <div class="flex flex-col gap-3 rounded-xl border border-[#e8ede5] bg-[#f8faf5] p-4 sm:flex-row sm:items-center sm:justify-between">

                            <div class="min-w-0">
                                <h3 class="break-words font-bold text-[#174d38]">
                                    {{ $task->title }}
                                </h3>

                                <p class="mt-1 text-sm text-gray-500">
                                    📚 {{ $task->subject?->name ?? 'Sem matéria vinculada' }}
                                </p>

                                <p class="mt-1 text-xs text-gray-500">
                                    📅 Entrega:
                                    {{ $task->due_date->format('d/m/Y') }}
                                </p>
                            </div>

                            <div class="flex flex-wrap items-center gap-2">

                                @if ($task->due_date->isToday())
                                    <span class="rounded-full bg-orange-100 px-3 py-1 text-xs font-bold text-orange-700">
                                        Hoje
                                    </span>
                                @elseif ($task->due_date->isTomorrow())
                                    <span class="rounded-full bg-blue-100 px-3 py-1 text-xs font-bold text-blue-700">
                                        Amanhã
                                    </span>
                                @else
                                    <span class="rounded-full bg-green-100 px-3 py-1 text-xs font-bold text-green-700">
                                        Pendente
                                    </span>
                                @endif

                                <a href="{{ route('tasks.edit', $task) }}"
                                   class="rounded-lg bg-[#174d38] px-3 py-2 text-xs font-bold text-white transition hover:bg-[#103c2c]">
                                    Ver tarefa
                                </a>

                            </div>
                        </div>

                    @empty

                        <div class="rounded-2xl border-2 border-dashed border-[#dce8d8] bg-[#f8faf5] px-5 py-10 text-center">

                            <div class="text-5xl">✨</div>

                            <h3 class="mt-4 text-lg font-bold text-[#174d38]">
                                Nenhuma tarefa próxima!
                            </h3>

                            <p class="mx-auto mt-2 max-w-md text-sm leading-relaxed text-gray-500">
                                Cadastre uma nova atividade com data de entrega
                                para começar a organizar sua rotina.
                            </p>

                            <a href="{{ route('tasks.create') }}"
                               class="mt-6 inline-flex rounded-xl bg-[#174d38] px-5 py-3 text-sm font-bold text-white transition hover:bg-[#103c2c]">
                                Cadastrar tarefa
                            </a>

                        </div>

                    @endforelse

                </div>

                @if ($totalTasks > 0)
                    <a href="{{ route('tasks.index') }}"
                       class="mt-6 inline-block text-sm font-bold text-[#174d38] hover:text-[#e98b50]">
                        Ver todas as tarefas →
                    </a>
                @endif

            </div>

            {{-- Dica --}}
            <aside class="rounded-2xl bg-[#e7f1d9] p-7">
                <div class="text-4xl">💡</div>

                <h2 class="mt-5 text-xl font-extrabold text-[#174d38]">
                    Dica do EducaPro
                </h2>

                <p class="mt-3 text-sm leading-relaxed text-[#47634b]">
                    Separe um momento do seu dia para revisar os conteúdos
                    estudados. A constância ajuda a manter sua rotina organizada.
                </p>

                <div class="mt-6 rounded-xl bg-white/70 p-4">
                    <p class="text-sm font-bold text-[#174d38]">
                        ✦ Organize. Aprenda. Evolua.
                    </p>
                </div>
            </aside>

        </section>

        {{-- Rodapé --}}
        <footer class="mt-12 border-t border-[#e3e9df] py-6 text-center">
            <p class="text-sm text-gray-500">
                © {{ date('Y') }} <strong class="text-[#174d38]">EducaPro</strong>.
                Seu futuro merece planejamento.
            </p>
        </footer>

    </main>
</div>
```

\</x-app-layout>
