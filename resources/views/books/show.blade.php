@extends('layouts.app')

@section('content')
    <h1 class="text-2xl font-bold mb-4">Detalhes do Livro</h1>

    <div class="bg-white p-6 rounded shadow max-w-lg">
        <p><strong>ID:</strong> {{ $book->Codl }}</p>
        <p><strong>Título:</strong> {{ $book->Titulo }}</p>
        <p><strong>Editora:</strong> {{ $book->Editora }}</p>
        <p><strong>Edição:</strong> {{ $book->Edicao }}</p>
        <p><strong>Ano:</strong> {{ $book->AnoPublicacao }}</p>
        <p><strong>Valor:</strong> R$ {{ number_format($book->Valor, 2, ',', '.') }}</p>

        @if ($book->authors?->isNotEmpty())
            <div class="mt-4">
                <h2 class="text-lg font-semibold mb-2">Autores</h2>

                <ul class="list-disc list-inside">
                    @foreach ($book->authors as $author)
                        <li>{{ $author->Nome }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @if ($book->subjects?->isNotEmpty())
            <div class="mt-4">
                <h2 class="text-lg font-semibold mb-2">Assuntos</h2>

                <ul class="list-disc list-inside">
                    @foreach ($book->subjects as $subject)
                        <li>{{ $subject->Descricao }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
    </div>

    <div class="mt-4 flex space-x-2">
        <a href="{{ route('books.edit', $book) }}" class="px-4 py-2 bg-yellow-500 text-white rounded hover:bg-yellow-600">
            Editar
        </a>

        <a href="{{ route('books.index') }}" class="px-4 py-2 bg-gray-500 text-white rounded hover:bg-gray-600">
            Voltar
        </a>
    </div>
@endsection
