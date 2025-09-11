<?php

namespace App\Actions\Subject;

use App\Models\Subject;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Throwable;

class DeleteSubjectAction
{
    public function execute(array $subjectIds): ?int
    {
        try {
            $this->unlinkBooks($subjectIds);

            return Subject::destroy($subjectIds);
        } catch (Throwable $exception) {
            Log::error("Erro ao excluir assunto: " . $exception->getMessage());

            return null;
        }
    }

    private function unlinkBooks(array $subjectIds): void
    {
        DB::table('Livro_Assunto')
            ->whereIn('Assunto_codAs', $subjectIds)
            ->delete();
    }
}
