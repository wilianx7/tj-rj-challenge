@extends('layouts.app')

@section('content')
    <h1 class="text-2xl font-bold mb-4">Detalhes do Autor</h1>

    <div class="bg-white p-6 rounded shadow max-w-md">
        <p><strong>ID:</strong> {{ $author->CodAu }}</p>
        <p><strong>Nome:</strong> {{ $author->Nome }}</p>

        @if ($author->books?->isNotEmpty())
            <div class="mt-4">
                <h2 class="text-lg font-semibold mb-2">Livros</h2>

                <ul class="list-disc list-inside">
                    @foreach ($author->books as $book)
                        <li>{{ $book->Titulo }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
    </div>

    <div class="mt-4 flex space-x-2">
        <a href="{{ route('authors.edit', $author) }}" class="px-4 py-2 bg-yellow-500 text-white rounded hover:bg-yellow-600">
            Editar
        </a>

        <a href="{{ route('authors.index') }}" class="px-4 py-2 bg-gray-500 text-white rounded hover:bg-gray-600">
            Voltar
        </a>
    </div>
@endsection
