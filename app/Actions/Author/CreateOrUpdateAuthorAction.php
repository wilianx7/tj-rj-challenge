<?php

namespace App\Actions\Author;

use App\DTOs\AuthorDTO;
use App\Models\Author;
use Illuminate\Support\Facades\Log;
use Throwable;

class CreateOrUpdateAuthorAction
{
    public function execute(AuthorDTO $authorDTO): ?Author
    {
        try {
            return Author::updateOrCreate(
                $authorDTO->only('id')->toArray(),
                $authorDTO->toArray()
            );
        } catch (Throwable $exception) {
            Log::error("Erro ao salvar autor: {$exception->getMessage()}");

            return null;
        }
    }
}
