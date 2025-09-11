<?php

namespace App\Actions\Book;

use App\DTOs\BookDTO;
use App\Models\Book;
use Illuminate\Support\Facades\Log;
use Throwable;

class CreateOrUpdateBookAction
{
    public function execute(BookDTO $bookDTO): ?Book
    {
        try {
            $book = Book::updateOrCreate(
                $bookDTO->only('id')->toArray(),
                $this->getAttributesToSave($bookDTO)
            );

            $book->authors()->sync($bookDTO->authorIds);
            $book->subjects()->sync($bookDTO->subjectIds);

            return $book;
        } catch (Throwable $exception) {
            Log::error("Erro ao salvar livro: {$exception->getMessage()}");

            return null;
        }
    }

    private function getAttributesToSave(BookDTO $bookDTO): array
    {
        $attributes = $bookDTO->except('authorIds', 'subjectIds')->toArray();

        if (!$attributes['Valor']) {
            unset($attributes['Valor']);
        }

        return $attributes;
    }
}
