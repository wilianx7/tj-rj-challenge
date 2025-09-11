<?php

namespace App\DTOs;


use Spatie\LaravelData\Attributes\MapOutputName;
use Spatie\LaravelData\Attributes\Validation\Exists;
use Spatie\LaravelData\Attributes\Validation\IntegerType;
use Spatie\LaravelData\Attributes\Validation\Nullable;
use Spatie\LaravelData\Data;
use Spatie\LaravelData\Attributes\Validation\Required;
use Spatie\LaravelData\Attributes\Validation\StringType;
use Spatie\LaravelData\Attributes\Validation\Max;

class AuthorDTO extends Data
{
    public function __construct(
        #[Nullable, IntegerType, MapOutputName('CodAu'), Exists('Autor', 'CodAu')]
        public ?int $id,

        #[Required, StringType, Max(40), MapOutputName('Nome')]
        public string $name,
    ) {}

    public static function messages(): array
    {
        return [
            'name.required' => 'O nome do autor é obrigatório.',
        ];
    }
}
