<x-app-layout>

    <x-slot name="header">
        <h2 class="font-bold text-2xl text-green-900">
            Nova matéria 📖
        </h2>
    </x-slot>

    <div class="py-10" style="background: #F8F7F0; min-height: 85vh;">
        <div class="max-w-2xl mx-auto px-4">

            <div class="bg-white rounded-xl shadow-sm p-8">

                <h1 class="text-2xl font-bold text-green-900 mb-6">
                    Cadastrar disciplina
                </h1>

                @if($errors->any())
                    <div class="bg-red-100 text-red-700 p-4 rounded-lg mb-5">
                        <ul class="list-disc ml-5">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('subjects.store') }}" method="POST">
                    @csrf

                    <div class="mb-5">
                        <label class="block font-semibold mb-2">
                            Nome da matéria
                        </label>

                        <input type="text"
                               name="name"
                               value="{{ old('name') }}"
                               required
                               maxlength="100"
                               placeholder="Ex.: Matemática"
                               class="w-full rounded-lg border-gray-300">
                    </div>

                    <div class="mb-5">
                        <label class="block font-semibold mb-2">
                            Descrição
                        </label>

                        <textarea name="description"
                                  rows="4"
                                  maxlength="1000"
                                  placeholder="Descreva sua matéria..."
                                  class="w-full rounded-lg border-gray-300">{{ old('description') }}</textarea>
                    </div>

                    <div class="mb-6">
                        <label class="block font-semibold mb-2">
                            Cor da matéria
                        </label>

                        <input type="color"
                               name="color"
                               value="{{ old('color', '#174D38') }}"
                               class="w-20 h-12 rounded">
                    </div>

                    <div class="flex gap-3">
                        <button type="submit"
                                class="px-6 py-3 rounded-lg text-white font-semibold"
                                style="background: #174D38;">
                            Salvar matéria
                        </button>

                        <a href="{{ route('subjects.index') }}"
                           class="px-6 py-3 rounded-lg bg-gray-200 text-gray-700">
                            Cancelar
                        </a>
                    </div>

                </form>

            </div>
        </div>
    </div>

</x-app-layout>