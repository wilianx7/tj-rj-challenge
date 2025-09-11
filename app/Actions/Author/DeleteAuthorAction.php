<?php

namespace App\Actions\Author;

use App\Models\Author;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Throwable;

class DeleteAuthorAction
{
    public function execute(array $authorIds): ?int
    {
        try {
            $this->unlinkBooks($authorIds);

            return Author::destroy($authorIds);
        } catch (Throwable $exception) {
            Log::error("Erro ao excluir autor: " . $exception->getMessage());

            return null;
        }
    }

    private function unlinkBooks(array $authorIds): void
    {
        DB::table('Livro_Autor')
            ->whereIn('Autor_CodAu', $authorIds)
            ->delete();
    }
}
