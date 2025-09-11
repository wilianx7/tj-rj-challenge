@extends('layouts.app')

@section('content')
    <h1 class="text-2xl font-bold mb-4">Cadastrar Assunto</h1>

    <form action="{{ route('subjects.store') }}" method="POST" class="bg-white p-6 rounded shadow max-w-lg">
        @csrf

        <div class="mb-4">
            <label for="description" class="block text-sm font-medium">Descrição</label>
            <input type="text" name="description" id="description" value="{{ old('description') }}" maxlength="20"
                   class="w-full border rounded p-2 mt-1 focus:ring focus:ring-blue-300" required>
        </div>

        <div class="flex justify-end space-x-2">
            <a href="{{ route('subjects.index') }}" class="px-4 py-2 bg-gray-500 text-white rounded hover:bg-gray-600">
                Cancelar
            </a>

            <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
                Salvar
            </button>
        </div>
    </form>
@endsection
