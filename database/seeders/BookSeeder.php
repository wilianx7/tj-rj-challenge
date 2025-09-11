<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Book;
use App\Models\Author;
use App\Models\Subject;

class BookSeeder extends Seeder
{
    public function run(): void
    {
        Book::factory()
            ->count(15)
            ->create()
            ->each(function ($book) {
                $authors = Author::inRandomOrder()->take(rand(1, 3))->pluck('CodAu');
                $subjects = Subject::inRandomOrder()->take(rand(1, 3))->pluck('CodAs');

                $book->authors()->attach($authors);
                $book->subjects()->attach($subjects);
            });
    }
}
