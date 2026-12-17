<x-app-layout>
    <div class="min-h-screen bg-[#f7f8f2]">
        <div class="max-w-4xl mx-auto px-6 py-10">

            {{-- Cabeçalho --}}
            <div class="mb-8">
                <a href="{{ route('notes.index') }}"
                   class="text-sm font-semibold text-[#e98b50] hover:text-[#174d38] transition">
                    ← Voltar para minhas anotações
                </a>

                <p class="text-sm font-semibold text-[#e98b50] uppercase tracking-wider mt-6">
                    Organização dos estudos
                </p>

                <h1 class="text-3xl font-bold text-[#174d38] mt-2">
                    Editar anotação
                </h1>

                <p class="text-gray-500 mt-2">
                    Atualize o conteúdo da sua anotação.
                </p>
            </div>

            {{-- Formulário --}}
            <div class="bg-white rounded-2xl border border-[#e8ede5] p-6 md:p-8">

                <form action="{{ route('notes.update', $note) }}" method="POST">
                    @csrf
                    @method('PUT')

                    {{-- Título --}}
                    <div class="mb-6">
                        <label for="title" class="block text-sm font-semibold text-[#174d38] mb-2">
                            Título da anotação
                        </label>

                        <input
                            type="text"
                            id="title"
                            name="title"
                            value="{{ old('title', $note->title) }}"
                            maxlength="150"
                            required
                            class="w-full rounded-xl border-[#dce5d8] focus:border-[#174d38] focus:ring-[#174d38] text-gray-700"
                        >

                        @error('title')
                            <p class="text-sm text-red-600 mt-2">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Matéria --}}
                    <div class="mb-6">
                        <label for="subject_id" class="block text-sm font-semibold text-[#174d38] mb-2">
                            Matéria
                        </label>

                        <select
                            id="subject_id"
                            name="subject_id"
                            class="w-full rounded-xl border-[#dce5d8] focus:border-[#174d38] focus:ring-[#174d38] text-gray-700"
                        >
                            <option value="">Sem matéria vinculada</option>

                            @foreach ($subjects as $subject)
                                <option value="{{ $subject->id }}"
                                    {{ old('subject_id', $note->subject_id) == $subject->id ? 'selected' : '' }}>
                                    {{ $subject->name }}
                                </option>
                            @endforeach
                        </select>

                        @error('subject_id')
                            <p class="text-sm text-red-600 mt-2">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Conteúdo --}}
                    <div class="mb-8">
                        <label for="content" class="block text-sm font-semibold text-[#174d38] mb-2">
                            Conteúdo da anotação
                        </label>

                        <textarea
                            id="content"
                            name="content"
                            rows="12"
                            required
                            class="w-full rounded-xl border-[#dce5d8] focus:border-[#174d38] focus:ring-[#174d38] text-gray-700"
                        >{{ old('content', $note->content) }}</textarea>

                        @error('content')
                            <p class="text-sm text-red-600 mt-2">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Botões --}}
                    <div class="flex flex-col-reverse sm:flex-row sm:justify-end gap-3">
                        <a href="{{ route('notes.index') }}"
                           class="px-6 py-3 rounded-xl border border-[#d