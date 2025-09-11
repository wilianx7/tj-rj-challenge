<?php

namespace App\DTOs;

use Spatie\LaravelData\Attributes\MapOutputName;
use Spatie\LaravelData\Attributes\Validation\Nullable;
use Spatie\LaravelData\Data;
use Spatie\LaravelData\Attributes\Validation\Required;
use Spatie\LaravelData\Attributes\Validation\StringType;
use Spatie\LaravelData\Attributes\Validation\Max;
use Spatie\LaravelData\Attributes\Validation\IntegerType;
use Spatie\LaravelData\Attributes\Validation\Digits;
use Spatie\LaravelData\Attributes\Validation\Numeric;
use Spatie\LaravelData\Attributes\Validation\Min;
use Spatie\LaravelData\Attributes\Validation\ArrayType;
use Spatie\LaravelData\Attributes\Validation\Exists;

class BookDTO extends Data
{
    public function __construct(
        #[Nullable, IntegerType, MapOutputName('Codl'), Exists('Livro', 'Codl')]
        public ?int $id,

        #[Required, StringType, Max(40), MapOutputName('Titulo')]
        public string $title,

        #[Nullable, StringType, Max(40), MapOutputName('Editora')]
        public ?string $publisher,

        #[Nullable, IntegerType, Min(1), MapOutputName('Edicao')]
        public ?int $edition,

        #[Nullable, Digits(4), MapOutputName('AnoPublicacao')]
        public ?int $publicationYear,

        #[Nullable, Numeric, Min(0), MapOutputName('Valor')]
        public ?float $price,

        #[Nullable, ArrayType]
        #[Exists('Autor', 'CodAu')]
        public ?array $authorIds,

        #[Nullable, ArrayType]
        #[Exists('Assunto', 'CodAs')]
        public ?array $subjectIds,
    ) {}

    public static function messages(): array
    {
        return [
            'title.required' => 'O título do livro é obrigatório.',
        ];
    }
}
