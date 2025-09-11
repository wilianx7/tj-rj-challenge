<?php

namespace App\Http\Controllers;

use App\Actions\Subject\CreateOrUpdateSubjectAction;
use App\Actions\Subject\DeleteSubjectAction;
use App\DTOs\SubjectDTO;
use App\Models\Subject;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

class SubjectController extends Controller
{
    public function index(): View
    {
        $subjects = Subject::paginate(10);

        return view('subjects.index', compact('subjects'));
    }

    public function show($id): View|RedirectResponse
    {
        $subject = Subject::with('books')->find($id);

        if (!$subject) {
            return $this->redirectBackWithError('Assunto não encontrado.');
        }

        return view('subjects.show', compact('subject'));
    }

    public function store(
        SubjectDTO $subjectDTO,
        CreateOrUpdateSubjectAction $createOrUpdateSubjectAction
    ): View|RedirectResponse
    {
        $subject = $createOrUpdateSubjectAction->execute($subjectDTO);

        if (!$subject) {
            return $this->redirectBackWithError('Erro ao salvar Assunto.');
        }

        return $this->redirectToViewWithSuccess('subjects.index', 'Assunto cadastrado com sucesso!');
    }

    public function update(
        SubjectDTO $subjectDTO,
        int $id,
        CreateOrUpdateSubjectAction $createOrUpdateSubjectAction
    ): View|RedirectResponse
    {
        $subjectDTO->id = $id;

        $subject = $createOrUpdateSubjectAction->execute($subjectDTO);

        if (!$subject) {
            return $this->redirectBackWithError('Erro ao atualizar Assunto.');
        }

        return $this->redirectToViewWithSuccess('subjects.index', 'Assunto atualizado com sucesso!');
    }

    public function destroy(int $id, DeleteSubjectAction $deleteSubjectAction): View|RedirectResponse
    {
        $deleteCount = $deleteSubjectAction->execute([$id]);

        if (!$deleteCount) {
            return back()->withInput()->withErrors('Erro ao excluir Assunto.');
        }

        return $this->redirectToViewWithSuccess('subjects.index', 'Assunto excluído com sucesso!');
    }

    public function create(): View
    {
        return view('subjects.create');
    }

    public function edit(int $id): View|RedirectResponse
    {
        $subject = Subject::find($id);

        if (!$subject) {
            return $this->redirectBackWithError('Assunto não encontrado.');
        }

        return view('subjects.edit', compact('subject'));
    }
}
