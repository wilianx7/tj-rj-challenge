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

class SubjectDTO extends Data
{
    public function __construct(
        #[Nullable, IntegerType, MapOutputName('CodAs'), Exists('Assunto', 'CodAs')]
        public ?int $id,

        #[Required, StringType, Max(20), MapOutputName('Descricao')]
        public string $description,
    ) {}

    public static function messages(): array
    {
        return [
            'description.required' => 'A descrição do assunto é obrigatório.',
        ];
    }
}
