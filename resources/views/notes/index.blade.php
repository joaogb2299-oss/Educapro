<x-app-layout>
    <div class="min-h-screen bg-[#f7f8f2]">
        <div class="max-w-7xl mx-auto px-6 py-10">

            {{-- Cabeçalho --}}
            <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-5 mb-8">
                <div>
                    <p class="text-sm font-semibold text-[#e98b50] uppercase tracking-wider">
                        Organização dos estudos
                    </p>

                    <h1 class="text-3xl font-bold text-[#174d38] mt-2">
                        Minhas anotações
                    </h1>

                    <p class="text-gray-500 mt-2">
                        Guarde ideias, resumos e conteúdos importantes em um só lugar.
                    </p>
                </div>

                <a href="{{ route('notes.create') }}"
                   class="inline-flex items-center justify-center gap-2 px-6 py-3 rounded-xl bg-[#174d38] text-white font-semibold hover:bg-[#103c2b] transition">
                    <span class="text-xl">+</span>
                    Nova anotação
                </a>
            </div>

            {{-- Mensagem de sucesso --}}
            @if (session('success'))
                <div class="mb-6 rounded-xl border border-green-200 bg-green-50 px-5 py-4 text-green-800">
                    {{ session('success') }}
                </div>
            @endif

            {{-- Erros de validação --}}
            @if ($errors->any())
                <div class="mb-6 rounded-xl border border-red-200 bg-red-50 px-5 py-4 text-red-700">
                    <ul class="list-disc pl-5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- Resumo --}}
            <div class="bg-white rounded-2xl border border-[#e8ede5] p-6 mb-8">
                <div class="flex items-center justify-between gap-4">
                    <div>
                        <p class="text-sm text-gray-500">Total de anotações</p>
                        <p class="text-3xl font-bold text-[#174d38] mt-1">
                            {{ $notes->count() }}
                        </p>
                    </div>

                    <div class="w-14 h-14 rounded-2xl bg-[#dff3a5] flex items-center justify-center text-2xl">
                        📝
                    </div>
                </div>
            </div>

            {{-- Lista de anotações --}}
            @if ($notes->isEmpty())

                <div class="bg-white border border-[#e8ede5] rounded-2xl p-10 text-center">
                    <div class="w-16 h-16 mx-auto rounded-2xl bg-[#f1f5e9] flex items-center justify-center text-3xl mb-5">
                        📚
                    </div>

                    <h2 class="text-xl font-bold text-[#174d38]">
                        Nenhuma anotação por enquanto
                    </h2>

                    <p class="text-gray-500 mt-2 max-w-md mx-auto">
                        Crie sua primeira anotação para guardar resumos, explicações e informações importantes das suas matérias.
                    </p>

                    <a href="{{ route('notes.create') }}"
                       class="inline-flex mt-6 px-6 py-3 rounded-xl bg-[#174d38] text-white font-semibold hover:bg-[#103c2b] transition">
                        Criar primeira anotação
                    </a>
                </div>

            @else

                <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6">
                    @foreach ($notes as $note)
                        <div class="bg-white rounded-2xl border border-[#e8ede5] p-6 flex flex-col hover:shadow-md transition">

                            {{-- Identificação --}}
                            <div class="flex items-start justify-between gap-3 mb-4">
                                <div class="w-11 h-11 rounded-xl bg-[#f1f5e9] flex items-center justify-center text-xl">
                                    📖
                                </div>

                                <span class="text-xs font-semibold rounded-full px-3 py-1 bg-[#fff1e7] text-[#c66b32]">
                                    {{ $note->subject?->name ?? 'Sem matéria' }}
                                </span>
                            </div>

                            {{-- Conteúdo --}}
                            <h2 class="text-lg font-bold text-[#174d38] break-words">
                                {{ $note->title }}
                            </h2>

                            <div class="text-sm text-gray-600 mt-3 leading-relaxed whitespace-pre-line break-words">
                                {{ \Illuminate\Support\Str::limit($note->content, 220) }}
                            </div>

                            <div class="mt-5 pt-4 border-t border-[#edf0e9] flex items-center justify-between gap-3">
                                <span class="text-xs text-gray-400">
                                    {{ $note->created_at->format('d/m/Y') }}
                                </span>

                                <div class="flex items-center gap-3">
                                    <a href="{{ route('notes.edit', $note) }}"
                                       class="text-sm font-semibold text-[#174d38] hover:text-[#e98b50] transition">
                                        Editar
                                    </a>

                                    <form action="{{ route('notes.destroy', $note) }}"
                                          method="POST"
                                          onsubmit="return confirm('Tem certeza que deseja excluir esta anotação?')">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="text-sm font-semibold text-red-500 hover:text-red-700 transition">
                                            Excluir
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

            @endif

        </div>
    </div>
</x-app-layout>