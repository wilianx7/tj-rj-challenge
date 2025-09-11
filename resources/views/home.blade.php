@extends('layouts.app')

@section('content')
    <div class="flex flex-col items-center justify-center">
        <h1 class="text-3xl font-bold mb-8">📚 Sistema de Livros</h1>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            <a href="{{ route('authors.index') }}"
               class="bg-white rounded-2xl shadow-md p-6 text-center hover:bg-blue-100 transition">
                <h2 class="text-xl font-semibold mb-2">👤 Autores</h2>
                <p class="text-gray-600">Gerencie os autores cadastrados</p>
            </a>

            <a href="{{ route('books.index') }}"
               class="bg-white rounded-2xl shadow-md p-6 text-center hover:bg-green-100 transition">
                <h2 class="text-xl font-semibold mb-2">📘 Livros</h2>
                <p class="text-gray-600">Cadastro e manutenção de livros</p>
            </a>

            <a href="{{ route('subjects.index') }}"
               class="bg-white rounded-2xl shadow-md p-6 text-center hover:bg-yellow-100 transition">
                <h2 class="text-xl font-semibold mb-2">🏷️ Assuntos</h2>
                <p class="text-gray-600">Organize os assuntos relacionados</p>
            </a>

            <a href="{{ route('reports.index') }}"
               class="bg-white rounded-2xl shadow-md p-6 text-center hover:bg-purple-100 transition">
                <h2 class="text-xl font-semibold mb-2">📊 Relatórios</h2>
                <p class="text-gray-600">Visualize e exporte relatórios</p>
            </a>
        </div>
    </div>
@endsection
