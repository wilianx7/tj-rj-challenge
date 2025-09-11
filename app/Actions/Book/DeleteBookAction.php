<?php

namespace App\Actions\Book;

use App\Models\Book;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Throwable;

class DeleteBookAction
{
    public function execute(array $bookIds): ?int
    {
        try {
            $this->unlinkAuthors($bookIds);

            $this->unlinkSubjects($bookIds);

            return Book::destroy($bookIds);
        } catch (Throwable $exception) {
            Log::error("Erro ao excluir livro: " . $exception->getMessage());

            return null;
        }
    }

    private function unlinkAuthors(array $bookIds): void
    {
        DB::table('Livro_Autor')
            ->whereIn('Livro_Codl', $bookIds)
            ->delete();
    }

    private function unlinkSubjects(array $bookIds): void
    {
        DB::table('Livro_Assunto')
            ->whereIn('Livro_Codl', $bookIds)
            ->delete();
    }
}
