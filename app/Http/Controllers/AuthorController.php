<?php

namespace App\Http\Controllers;

use App\Actions\Author\CreateOrUpdateAuthorAction;
use App\Actions\Author\DeleteAuthorAction;
use App\DTOs\AuthorDTO;
use App\Models\Author;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

class AuthorController extends Controller
{
    public function index(): View
    {
        $authors = Author::paginate(10);

        return view('authors.index', compact('authors'));
    }

    public function show($id): View|RedirectResponse
    {
        $author = Author::with('books')->find($id);

        if (!$author) {
            return $this->redirectBackWithError('Autor não encontrado.');
        }

        return view('authors.show', compact('author'));
    }

    public function store(
        AuthorDTO $authorDTO,
        CreateOrUpdateAuthorAction $createOrUpdateAuthorAction
    ): View|RedirectResponse
    {
        $author = $createOrUpdateAuthorAction->execute($authorDTO);

        if (!$author) {
            return $this->redirectBackWithError('Erro ao salvar Autor.');
        }

        return $this->redirectToViewWithSuccess('authors.index', 'Autor cadastrado com sucesso!');
    }

    public function update(
        AuthorDTO $authorDTO,
        int $id,
        CreateOrUpdateAuthorAction $createOrUpdateAuthorAction
    ): View|RedirectResponse
    {
        $authorDTO->id = $id;

        $author = $createOrUpdateAuthorAction->execute($authorDTO);

        if (!$author) {
            return $this->redirectBackWithError('Erro ao atualizar Autor.');
        }

        return $this->redirectToViewWithSuccess('authors.index', 'Autor atualizado com sucesso!');
    }

    public function destroy(int $id, DeleteAuthorAction $deleteAuthorAction): View|RedirectResponse
    {
        $deleteCount = $deleteAuthorAction->execute([$id]);

        if (!$deleteCount) {
            return $this->redirectBackWithError('Erro ao excluir Autor.');
        }

        return $this->redirectToViewWithSuccess('authors.index', 'Autor excluído com sucesso!');
    }

    public function create(): View
    {
        return view('authors.create');
    }

    public function edit(int $id): View|RedirectResponse
    {
        $author = Author::find($id);

        if (!$author) {
            return $this->redirectBackWithError('Autor não encontrado.');
        }

        return view('authors.edit', compact('author'));
    }
}
