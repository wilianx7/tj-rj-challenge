<?php

namespace App\Actions\Subject;

use App\DTOs\SubjectDTO;
use App\Models\Subject;
use Illuminate\Support\Facades\Log;
use Throwable;

class CreateOrUpdateSubjectAction
{
    public function execute(SubjectDTO $subjectDTO): ?Subject
    {
        try {
            return Subject::updateOrCreate(
                $subjectDTO->only('id')->toArray(),
                $subjectDTO->toArray()
            );
        } catch (Throwable $exception) {
            Log::error("Erro ao salvar assunto: {$exception->getMessage()}");

            return null;
        }
    }
}
