<?php

namespace App\Http\Controllers;

use App\Actions\Book\CreateOrUpdateBookAction;
use App\Actions\Book\DeleteBookAction;
use App\DTOs\BookDTO;
use App\Models\Author;
use App\Models\Book;
use App\Models\Subject;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

class BookController extends Controller
{
    public function index(): View
    {
        $books = Book::with(['authors', 'subjects'])->paginate(10);

        return view('books.index', compact('books'));
    }

    public function show($id): View|RedirectResponse
    {
        $book = Book::with(['authors', 'subjects'])->find($id);

        if (!$book) {
            return $this->redirectBackWithError('Livro não encontrado.');
        }

        return view('books.show', compact('book'));
    }

    public function store(
        BookDTO $bookDTO,
        CreateOrUpdateBookAction $createOrUpdateBookAction
    ): View|RedirectResponse
    {
        $book = $createOrUpdateBookAction->execute($bookDTO);

        if (!$book) {
            return $this->redirectBackWithError('Erro ao salvar Livro.');
        }

        return $this->redirectToViewWithSuccess('books.index', 'Livro cadastrado com sucesso!');
    }

    public function update(
        BookDTO $bookDTO,
        int $id,
        CreateOrUpdateBookAction $createOrUpdateBookAction
    ): View|RedirectResponse
    {
        $bookDTO->id = $id;

        $book = $createOrUpdateBookAction->execute($bookDTO);

        if (!$book) {
            return $this->redirectBackWithError('Erro ao atualizar Livro.');
        }

        return $this->redirectToViewWithSuccess('books.index', 'Livro atualizado com sucesso!');
    }

    public function destroy(int $id, DeleteBookAction $deleteBookAction): View|RedirectResponse
    {
        $deleteCount = $deleteBookAction->execute([$id]);

        if (!$deleteCount) {
            return $this->redirectBackWithError('Erro ao excluir Livro.');
        }

        return $this->redirectToViewWithSuccess('books.index', 'Livro excluído com sucesso!');
    }

    public function create(): View
    {
        $authors = Author::all();
        $subjects = Subject::all();

        return view('books.create', compact('authors', 'subjects'));
    }

    public function edit(int $id): View|RedirectResponse
    {
        $book = Book::with(['authors', 'subjects'])->find($id);

        if (!$book) {
            return $this->redirectBackWithError('Livro não encontrado.');
        }

        $authors = Author::all();
        $subjects = Subject::all();

        return view('books.edit', compact('book', 'authors', 'subjects'));
    }
}
