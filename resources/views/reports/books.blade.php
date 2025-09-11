@extends('layouts.app')

@section('content')
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold">Relatório de Livros por Autor</h1>

        <div class="flex gap-6">
            <a href="{{ route('home') }}"
               class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
                Home
            </a>

            <a href="{{ route('reports.pdf') }}"
               class="px-4 py-2 bg-red-600 text-white rounded hover:bg-red-700">
                Exportar PDF
            </a>

            <a href="{{ route('reports.excel') }}"
               class="px-4 py-2 bg-green-600 text-white rounded hover:bg-green-700">
                Exportar Excel
            </a>
        </div>
    </div>

    <table class="w-full border border-gray-300 bg-white shadow rounded">
        <thead class="bg-gray-200 text-gray-700">
        <tr>
            <th class="px-4 py-2">Autor</th>
            <th class="px-4 py-2">Título</th>
            <th class="px-4 py-2">Editora</th>
            <th class="px-4 py-2">Edição</th>
            <th class="px-4 py-2">Ano</th>
            <th class="px-4 py-2">Valor (R$)</th>
            <th class="px-4 py-2">Assuntos</th>
        </tr>
        </thead>

        <tbody>
        @forelse ($data as $row)
            <tr class="border-t hover:bg-gray-50">
                <td class="px-4 py-2 border">{{ $row->author_name }}</td>
                <td class="px-4 py-2 border">{{ $row->book_title }}</td>
                <td class="px-4 py-2 border">{{ $row->book_publisher }}</td>
                <td class="px-4 py-2 border">{{ $row->book_edition }}</td>
                <td class="px-4 py-2 border">{{ $row->book_publication_year }}</td>
                <td class="px-4 py-2 border">{{ number_format($row->book_price, 2, ',', '.') }}</td>
                <td class="px-4 py-2 border">{{ $row->book_subjects }}</td>
            </tr>
        @empty
            <tr>
                <td colspan="7" class="px-4 py-2 text-center text-gray-500">Relatório não encontrado.</td>
            </tr>
        @endforelse
        </tbody>
    </table>

    <div class="mt-4">
        {{ $data->links() }}
    </div>
@endsection
