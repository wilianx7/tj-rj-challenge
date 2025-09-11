@extends('layouts.app')

@section('content')
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold">Lista de Livros</h1>

        <div class="flex gap-6">
            <a href="{{ route('home') }}"
               class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
                Home
            </a>

            <a href="{{ route('books.create') }}"
               class="px-4 py-2 bg-green-600 text-white rounded hover:bg-green-700">
                + Novo Livro
            </a>
        </div>
    </div>

    <table class="w-full border border-gray-300 bg-white shadow rounded">
        <thead class="bg-gray-200 text-gray-700">
            <tr>
                <th class="px-4 py-2">ID</th>
                <th class="px-4 py-2">Título</th>
                <th class="px-4 py-2">Editora</th>
                <th class="px-4 py-2">Edição</th>
                <th class="px-4 py-2">Ano</th>
                <th class="px-4 py-2">Valor (R$)</th>
                <th class="px-4 py-2 w-48">Ações</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($books as $book)
                <tr class="border-t hover:bg-gray-50">
                    <td class="px-4 py-2 border">{{ $book->Codl }}</td>
                    <td class="px-4 py-2 border">{{ $book->Titulo }}</td>
                    <td class="px-4 py-2 border">{{ $book->Editora }}</td>
                    <td class="px-4 py-2 border">{{ $book->Edicao }}</td>
                    <td class="px-4 py-2 border">{{ $book->AnoPublicacao }}</td>
                    <td class="px-4 py-2 border">{{ number_format($book->Valor, 2, ',', '.') }}</td>

                    <td class="px-4 py-2 flex space-x-2">
                        <a href="{{ route('books.show', $book) }}"
                           class="px-2 py-1 bg-gray-600 text-white rounded hover:bg-gray-700 text-sm">
                            Ver
                        </a>

                        <a href="{{ route('books.edit', $book) }}"
                           class="px-2 py-1 bg-yellow-500 text-white rounded hover:bg-yellow-600 text-sm">
                            Editar
                        </a>

                        <form action="{{ route('books.destroy', $book) }}" method="POST"
                              onsubmit="return confirm('Tem certeza que deseja excluir este livro?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="px-2 py-1 bg-red-600 text-white rounded hover:bg-red-700 text-sm">
                                Excluir
                            </button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="px-4 py-2 text-center text-gray-500">Nenhum livro cadastrado.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="mt-4">
        {{ $books->links() }}
    </div>
@endsection
