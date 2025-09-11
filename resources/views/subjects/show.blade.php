@extends('layouts.app')

@section('content')
    <h1 class="text-2xl font-bold mb-4">Detalhes do Assunto</h1>

    <div class="bg-white p-6 rounded shadow max-w-lg">
        <p><strong>ID:</strong> {{ $subject->CodAs }}</p>
        <p><strong>Descrição:</strong> {{ $subject->Descricao }}</p>
    </div>

    <div class="mt-4 flex space-x-2">
        <a href="{{ route('subjects.edit', $subject) }}" class="px-4 py-2 bg-yellow-500 text-white rounded hover:bg-yellow-600">
            Editar
        </a>

        <a href="{{ route('subjects.index') }}" class="px-4 py-2 bg-gray-500 text-white rounded hover:bg-gray-600">
            Voltar
        </a>
    </div>
@endsection
