<x-app-layout>
    <div style="background:#f7f5ef; min-height:100vh; padding:40px 20px;">
        <div style="max-width:1100px; margin:auto;">

            <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:20px; margin-bottom:30px;">
                <div>
                    <h1 style="font-size:32px; font-weight:800; color:#244b36;">
                        Minhas tarefas
                    </h1>
                    <p style="color:#777; margin-top:5px;">
                        Organize suas atividades e acompanhe seus estudos.
                    </p>
                </div>

                <a href="{{ route('tasks.create') }}"
                   style="background:#285c3d; color:white; padding:13px 22px; border-radius:10px; text-decoration:none; font-weight:bold;">
                    + Nova tarefa
                </a>
            </div>

            @if(session('success'))
                <div style="background:#d9f4df; color:#24613a; padding:15px; border-radius:10px; margin-bottom:20px;">
                    {{ session('success') }}
                </div>
            @endif

            <div style="background:white; padding:20px; border-radius:15px; margin-bottom:25px;">
                <form method="GET" action="{{ route('tasks.index') }}"
                      style="display:flex; gap:12px; flex-wrap:wrap;">

                    <select name="status"
                            style="padding:10px; min-width:165px; box-sizing:border-box; border:1px solid #ddd; border-radius:8px;">
                        <option value="">Todos os status</option>
                        <option value="pendente" {{ request('status') == 'pendente' ? 'selected' : '' }}>Pendente</option>
                        <option value="concluida" {{ request('status') == 'concluida' ? 'selected' : '' }}>Concluída</option>
                    </select>

                    <select name="priority"
                            style="padding:10px; min-width:190px; box-sizing:border-box; border:1px solid #ddd; border-radius:8px;">
                        <option value="">Todas as prioridades</option>
                        <option value="baixa" {{ request('priority') == 'baixa' ? 'selected' : '' }}>Baixa</option>
                        <option value="media" {{ request('priority') == 'media' ? 'selected' : '' }}>Média</option>
                        <option value="alta" {{ request('priority') == 'alta' ? 'selected' : '' }}>Alta</option>
                    </select>

                    <button type="submit"
                            style="background:#e58b42; color:white; padding:10px 20px; border:0; border-radius:8px; cursor:pointer;">
                        Filtrar
                    </button>

                    <a href="{{ route('tasks.index') }}"
                       style="padding:10px; color:#555; text-decoration:none;">
                        Limpar
                    </a>
                </form>
            </div>

            @forelse($tasks as $task)
                <div style="background:white; padding:22px; border-radius:15px; margin-bottom:15px; border-left:6px solid {{ $task->status == 'concluida' ? '#4caf70' : ($task->priority == 'alta' ? '#e36b55' : '#e5a348') }};">

                    <div style="display:flex; justify-content:space-between; align-items:flex-start; flex-wrap:wrap; gap:15px;">

                        <div style="flex:1;">
                            <h2 style="font-size:21px; font-weight:700; color:#244b36;">
                                {{ $task->title }}
                            </h2>

                            <p style="color:#777; margin-top:7px;">
                                {{ $task->description ?: 'Sem descrição.' }}
                            </p>

                            <p style="margin-top:12px; color:#666; font-size:14px;">
                                Matéria: {{ $task->subject->name ?? 'Sem matéria' }}
                            </p>

                            <p style="color:#666; font-size:14px;">
                                Prazo: {{ $task->due_date ? $task->due_date->format('d/m/Y') : 'Não definido' }}
                            </p>

                            <div style="display:flex; gap:10px; flex-wrap:wrap; margin-top:12px;">
                                <span style="background:#fff0dd; color:#9b5b19; padding:5px 10px; border-radius:20px; font-size:12px;">
                                    Prioridade: {{ ucfirst($task->priority) }}
                                </span>

                                <span style="background:{{ $task->status == 'concluida' ? '#dcf5e3' : '#fff3d5' }}; color:{{ $task->status == 'concluida' ? '#287443' : '#956a19' }}; padding:5px 10px; border-radius:20px; font-size:12px;">
                                    {{ $task->status == 'concluida' ? 'Concluída' : 'Pendente' }}
                                </span>
                            </div>
                        </div>

                        <div style="display:flex; gap:8px; flex-wrap:wrap;">

                            <form method="POST" action="{{ route('tasks.complete', $task) }}">
                                @csrf
                                @method('PATCH')

                                <button type="submit"
                                        style="background:#285c3d; color:white; padding:9px 12px; border:0; border-radius:8px; cursor:pointer;">
                                    {{ $task->status == 'concluida' ? 'Reabrir' : 'Concluir' }}
                                </button>
                            </form>

                            <a href="{{ route('tasks.edit', $task) }}"
                               style="background:#e58b42; color:white; padding:9px 12px; border-radius:8px; text-decoration:none;">
                                Editar
                            </a>

                            <form method="POST" action="{{ route('tasks.destroy', $task) }}"
                                  onsubmit="return confirm('Deseja realmente excluir esta tarefa?')">
                                @csrf
                                @method('DELETE')

                                <button type="submit"
                                        style="background:#b94343; color:white; padding:9px 12px; border:0; border-radius:8px; cursor:pointer;">
                                    Excluir
                                </button>
                            </form>

                        </div>
                    </div>
                </div>
            @empty
                <div style="background:white; padding:55px 20px; border-radius:15px; text-align:center;">
                    <h2 style="font-size:23px; color:#285c3d; font-weight:bold;">
                        Nenhuma tarefa encontrada
                    </h2>

                    <p style="color:#777; margin:12px 0 22px;">
                        Cadastre sua primeira tarefa e comece a organizar seus estudos.
                    </p>

                    <a href="{{ route('tasks.create') }}"
                       style="background:#285c3d; color:white; padding:12px 20px; border-radius:9px; text-decoration:none;">
                        Cadastrar tarefa
                    </a>
                </div>
            @endforelse

        </div>
    </div>
</x-app-layout>