<x-app-layout>
    <div style="background:#f7f5ef; min-height:100vh; padding:40px 20px;">
        <div style="max-width:750px; margin:auto;">

            <a href="{{ route('tasks.index') }}"
               style="color:#285c3d; text-decoration:none; font-weight:bold;">
                ← Voltar para tarefas
            </a>

            <div style="background:white; padding:35px; border-radius:18px; margin-top:20px;">

                <h1 style="font-size:30px; font-weight:800; color:#244b36;">
                    Nova tarefa
                </h1>

                <p style="color:#777; margin:8px 0 25px;">
                    Preencha as informações para organizar sua atividade.
                </p>

                <form method="POST" action="{{ route('tasks.store') }}">
                    @csrf

                    <div style="margin-bottom:20px;">
                        <label style="display:block; font-weight:bold; margin-bottom:8px;">
                            Nome da tarefa *
                        </label>

                        <input type="text" name="title" value="{{ old('title') }}"
                               placeholder="Ex: Estudar matemática"
                               required
                               style="width:100%; padding:12px; border:1px solid #ddd; border-radius:9px;">

                        @error('title')
                            <p style="color:#c0392b;">{{ $message }}</p>
                        @enderror
                    </div>

                    <div style="margin-bottom:20px;">
                        <label style="display:block; font-weight:bold; margin-bottom:8px;">
                            Descrição
                        </label>

                        <textarea name="description" rows="4"
                                  placeholder="Descreva o que precisa ser feito..."
                                  style="width:100%; padding:12px; border:1px solid #ddd; border-radius:9px;">{{ old('description') }}</textarea>

                        @error('description')
                            <p style="color:#c0392b;">{{ $message }}</p>
                        @enderror
                    </div>

                    <div style="margin-bottom:20px;">
                        <label style="display:block; font-weight:bold; margin-bottom:8px;">
                            Matéria
                        </label>

                        <select name="subject_id"
                                style="width:100%; padding:12px; border:1px solid #ddd; border-radius:9px;">
                            <option value="">Sem matéria</option>

                            @foreach($subjects as $subject)
                                <option value="{{ $subject->id }}"
                                    {{ old('subject_id') == $subject->id ? 'selected' : '' }}>
                                    {{ $subject->name }}
                                </option>
                            @endforeach
                        </select>

                        @error('subject_id')
                            <p style="color:#c0392b;">{{ $message }}</p>
                        @enderror
                    </div>

                    <div style="display:grid; grid-template-columns:1fr 1fr; gap:18px; margin-bottom:25px;">

                        <div>
                            <label style="display:block; font-weight:bold; margin-bottom:8px;">
                                Prazo
                            </label>

                            <input type="date" name="due_date" value="{{ old('due_date') }}"
                                   style="width:100%; padding:12px; border:1px solid #ddd; border-radius:9px;">

                            @error('due_date')
                                <p style="color:#c0392b;">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label style="display:block; font-weight:bold; margin-bottom:8px;">
                                Prioridade *
                            </label>

                            <select name="priority" required
                                    style="width:100%; padding:12px; border:1px solid #ddd; border-radius:9px;">
                                <option value="baixa" {{ old('priority', 'media') == 'baixa' ? 'selected' : '' }}>Baixa</option>
                                <option value="media" {{ old('priority', 'media') == 'media' ? 'selected' : '' }}>Média</option>
                                <option value="alta" {{ old('priority') == 'alta' ? 'selected' : '' }}>Alta</option>
                            </select>

                            @error('priority')
                                <p style="color:#c0392b;">{{ $message }}</p>
                            @enderror
                        </div>

                    </div>

                    <button type="submit"
                            style="background:#285c3d; color:white; padding:14px 25px; border:0; border-radius:9px; font-weight:bold; cursor:pointer;">
                        Salvar tarefa
                    </button>

                    <a href="{{ route('tasks.index') }}"
                       style="margin-left:12px; color:#777; text-decoration:none;">
                        Cancelar
                    </a>

                </form>
            </div>
        </div>
    </div>
</x-app-layout>