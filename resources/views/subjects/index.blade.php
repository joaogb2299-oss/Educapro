<x-app-layout>
    <style>
        .subjects-page {
            background: #f7f8f2;
            min-height: 85vh;
            padding: 55px 24px;
        }

        .subjects-container {
            max-width: 1150px;
            margin: auto;
        }

        .subjects-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
            margin-bottom: 35px;
        }

        .subjects-label {
            color: #e98a4a;
            font-size: 12px;
            font-weight: 800;
            letter-spacing: 2px;
            text-transform: uppercase;
        }

        .subjects-title {
            color: #174d38;
            font-size: 34px;
            font-weight: 800;
            margin-top: 8px;
        }

        .subjects-description {
            color: #777f78;
            margin-top: 8px;
            font-size: 15px;
        }

        .new-subject-button {
            background: #174d38;
            color: white;
            padding: 15px 23px;
            border-radius: 12px;
            font-weight: 700;
            text-decoration: none;
            transition: .2s;
            white-space: nowrap;
        }

        .new-subject-button:hover {
            background: #e98a4a;
            transform: translateY(-2px);
        }

        .empty-subjects {
            background: white;
            border: 1px solid #e8ece5;
            border-radius: 22px;
            padding: 65px 25px;
            text-align: center;
            box-shadow: 0 8px 30px rgba(23, 77, 56, .05);
        }

        .empty-icon {
            width: 85px;
            height: 85px;
            background: #edf6df;
            border-radius: 25px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 40px;
            margin: 0 auto 22px;
        }

        .empty-title {
            color: #174d38;
            font-size: 23px;
            font-weight: 800;
        }

        .empty-description {
            color: #858b85;
            margin-top: 10px;
            font-size: 15px;
        }

        .subjects-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
            gap: 22px;
        }

        .subject-card {
            background: white;
            padding: 25px;
            border-radius: 18px;
            border: 1px solid #e8ece5;
            box-shadow: 0 5px 20px rgba(23, 77, 56, .05);
        }

        .subject-card h2 {
            color: #174d38;
            font-size: 20px;
            font-weight: 800;
        }

        .subject-card p {
            color: #858b85;
            margin-top: 12px;
        }

        .subject-actions {
            display: flex;
            justify-content: space-between;
            margin-top: 25px;
            padding-top: 18px;
            border-top: 1px solid #edf0eb;
        }

        .success-message {
            background: #e5f5df;
            color: #174d38;
            padding: 15px;
            border-radius: 12px;
            margin-bottom: 25px;
        }

        @media (max-width: 650px) {
            .subjects-header {
                align-items: flex-start;
                flex-direction: column;
            }

            .subjects-title {
                font-size: 28px;
            }
        }
    </style>

    <div class="subjects-page">
        <div class="subjects-container">

            <div class="subjects-header">
                <div>
                    <div class="subjects-label">Organização escolar</div>

                    <h1 class="subjects-title">
                        Minhas matérias 📚
                    </h1>

                    <p class="subjects-description">
                        Todas as suas disciplinas organizadas em um só lugar.
                    </p>
                </div>

                <a href="{{ route('subjects.create') }}" class="new-subject-button">
                    + Nova matéria
                </a>
            </div>

            @if (session('success'))
                <div class="success-message">
                    {{ session('success') }}
                </div>
            @endif

            @if ($subjects->count() > 0)

                <div class="subjects-grid">

                    @foreach ($subjects as $subject)
                        <div class="subject-card">

                            <div style="font-size: 35px; margin-bottom: 15px;">
                                📖
                            </div>

                            <h2>{{ $subject->name }}</h2>

                            <p>
                                {{ $subject->description ?: 'Sem descrição cadastrada.' }}
                            </p>

                            <div class="subject-actions">
                                <a href="{{ route('subjects.edit', $subject) }}"
                                   style="color: #174d38; font-weight: 700;">
                                    Editar
                                </a>

                                <form action="{{ route('subjects.destroy', $subject) }}"
                                      method="POST"
                                      onsubmit="return confirm('Deseja excluir esta matéria?')">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                            style="color: #dc5555; font-weight: 700;">
                                        Excluir
                                    </button>
                                </form>
                            </div>

                        </div>
                    @endforeach

                </div>

            @else

                <div class="empty-subjects">

                    <div class="empty-icon">📚</div>

                    <h2 class="empty-title">
                        Sua jornada começa aqui!
                    </h2>

                    <p class="empty-description">
                        Você ainda não cadastrou nenhuma matéria.
                        Adicione sua primeira disciplina e comece a organizar seus estudos.
                    </p>

                    <a href="{{ route('subjects.create') }}"
                       class="new-subject-button"
                       style="display: inline-block; margin-top: 28px;">
                        + Cadastrar primeira matéria
                    </a>

                </div>

            @endif

        </div>
    </div>
</x-app-layout>