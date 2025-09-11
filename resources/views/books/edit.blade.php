@extends('layouts.app')

@section('content')
    <h1 class="text-2xl font-bold mb-4">Editar Livro</h1>

    <form action="{{ route('books.update', $book) }}" method="POST" id="bookForm" class="bg-white p-6 rounded shadow max-w-lg">
        @csrf
        @method('PUT')

        <div class="mb-4">
            <label for="title" class="block text-sm font-medium">Título</label>
            <input type="text" name="title" id="title" value="{{ old('title', $book->Titulo) }}"
                   maxlength="40" class="w-full border rounded p-2 mt-1 focus:ring focus:ring-blue-300" required>
        </div>

        <div class="mb-4">
            <label for="publisher" class="block text-sm font-medium">Editora</label>
            <input type="text" name="publisher" id="publisher" value="{{ old('publisher', $book->Editora) }}"
                   maxlength="40" class="w-full border rounded p-2 mt-1 focus:ring focus:ring-blue-300">
        </div>

        <div class="mb-4">
            <label for="edition" class="block text-sm font-medium">Edição</label>
            <input type="number" min="1" name="edition" id="edition" value="{{ old('edition', $book->Edicao) }}"
                   class="w-full border rounded p-2 mt-1 focus:ring focus:ring-blue-300">
        </div>

        <div class="mb-4">
            <label for="publicationYear" class="block text-sm font-medium">Ano de Publicação</label>
            <select name="publicationYear" id="publicationYear"
                    class="w-full border rounded p-2 mt-1 focus:ring focus:ring-blue-300">
                <option value="">Selecione o ano</option>
                @for ($year = date('Y'); $year >= 1900; $year--)
                    <option value="{{ $year }}" {{ old('publicationYear', $book->AnoPublicacao) == $year ? 'selected' : '' }}>
                        {{ $year }}
                    </option>
                @endfor
            </select>
        </div>

        <div class="mb-4">
            <label for="price" class="block text-sm font-medium">Valor (R$)</label>
            <input type="text" name="price" id="price" value="{{ old('price', $book->Valor) }}"
                   class="w-full border rounded p-2 mt-1 focus:ring focus:ring-blue-300">
        </div>

        <div class="mb-4">
            <label class="block text-sm font-medium mb-2">Autores</label>
            <div class="border rounded h-40 overflow-y-auto">
                @if($authors->isEmpty())
                    <span class="block text-center text-sm py-2 w-full bg-gray-100">Não há autores cadastrados</span>
                @endif

                @foreach($authors as $index => $author)
                    <label class="flex items-center p-2 cursor-pointer {{ $index % 2 === 0 ? 'bg-white' : 'bg-gray-100' }}">
                        <input type="checkbox" name="authorIds[]" value="{{ $author->CodAu }}"
                               {{ collect(old('authors', $book->authors->pluck('CodAu')))->contains($author->CodAu) ? 'checked' : '' }}
                               class="mr-2">
                        {{ $author->Nome }}
                    </label>
                @endforeach
            </div>
        </div>

        <div class="mb-4">
            <label class="block text-sm font-medium mb-2">Assuntos</label>
            <div class="border rounded h-40 overflow-y-auto">
                @if($subjects->isEmpty())
                    <span class="block text-center text-sm py-2 w-full bg-gray-100">Não há assuntos cadastrados</span>
                @endif

                @foreach($subjects as $index => $subject)
                    <label class="flex items-center p-2 cursor-pointer {{ $index % 2 === 0 ? 'bg-white' : 'bg-gray-100' }}">
                        <input type="checkbox" name="subjectIds[]" value="{{ $subject->CodAs }}"
                               {{ collect(old('subjects', $book->subjects->pluck('CodAs')))->contains($subject->CodAs) ? 'checked' : '' }}
                               class="mr-2">
                        {{ $subject->Descricao }}
                    </label>
                @endforeach
            </div>
        </div>

        <div class="flex justify-end space-x-2">
            <a href="{{ route('books.index') }}" class="px-4 py-2 bg-gray-500 text-white rounded hover:bg-gray-600">
                Cancelar
            </a>

            <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
                Atualizar
            </button>
        </div>
    </form>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const priceInput = document.getElementById('price');
            const form = document.getElementById('bookForm');

            let value = priceInput.value.replace(/\D/g, '');

            value = (value / 100).toFixed(2) + '';
            value = value.replace('.', ',');
            value = value.replace(/\B(?=(\d{3})+(?!\d))/g, '.');

            priceInput.value = value;

            priceInput.addEventListener('input', function (e) {
                let value = e.target.value.replace(/\D/g, '');

                value = (value / 100).toFixed(2) + '';
                value = value.replace('.', ',');
                value = value.replace(/\B(?=(\d{3})+(?!\d))/g, '.');

                e.target.value = value;
            });

            form.addEventListener('submit', function () {
                if (!priceInput.value) {
                    return;
                }

                let raw = priceInput.value.replace(/\./g, '').replace(',', '.');

                priceInput.value = parseFloat(raw).toFixed(2);
            });
        });
    </script>
@endsection
