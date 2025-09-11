<?php

namespace Feature;

use App\Models\Author;
use App\Models\Book;
use App\Models\Subject;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BookControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_book_listing()
    {
        $book = Book::factory()->create();

        $response = $this->get(route('books.index'));

        $response->assertStatus(200);
        $response->assertSeeText($book->title);
    }

    public function test_book_show()
    {
        $book = Book::factory()->create();

        $response = $this->get(route('books.show', $book->Codl));

        $response->assertStatus(200);
        $response->assertSeeText($book->title);
    }

    public function test_book_creation_with_authors_and_subjects()
    {
        $authors = Author::factory()->count(2)->create();
        $subjects = Subject::factory()->count(2)->create();

        $data = [
            'title' => 'Livro de Teste',
            'publisher' => 'Editora Teste',
            'edition' => 1,
            'publicationYear' => 2023,
            'price' => 59.90,
            'authorIds' => $authors->pluck('CodAu')->toArray(),
            'subjectIds' => $subjects->pluck('CodAs')->toArray(),
        ];

        $response = $this->post(route('books.store'), $data);

        $response->assertRedirect(route('books.index'));
        $this->assertDatabaseHas('Livro', ['Titulo' => $data['title']]);

        $book = Book::where('Titulo', $data['title'])->first();

        $this->assertCount(2, $book->authors);
        $this->assertCount(2, $book->subjects);
    }

    public function test_book_update_and_syncs_relations()
    {
        $book = Book::factory()->create();
        $authors = Author::factory()->count(2)->create();
        $subjects = Subject::factory()->count(2)->create();

        $data = [
            'title' => 'Livro Atualizado',
            'publisher' => 'Editora Nova',
            'edition' => 2,
            'publicationYear' => 2022,
            'price' => 89.90,
            'authorIds' => $authors->pluck('CodAu')->toArray(),
            'subjectIds' => $subjects->pluck('CodAs')->toArray(),
        ];

        $response = $this->put(route('books.update', $book->Codl), $data);

        $response->assertRedirect(route('books.index'));
        $this->assertDatabaseHas('Livro', ['Titulo' => $data['title']]);

        $book->refresh();

        $this->assertCount(2, $book->authors);
        $this->assertCount(2, $book->subjects);
    }

    public function test_book_deletion_and_relations_detach()
    {
        $book = Book::factory()->create();
        $authors = Author::factory()->count(2)->create();
        $subjects = Subject::factory()->count(2)->create();

        $book->authors()->attach($authors);
        $book->subjects()->attach($subjects);

        $response = $this->delete(route('books.destroy', $book->Codl));

        $response->assertRedirect(route('books.index'));
        $this->assertDatabaseMissing('Livro', ['Codl' => $book->Codl]);
    }

    /** Rules Validation */

    public function test_title_requirement()
    {
        $response = $this->post(route('books.store'), []);
        $response->assertSessionHasErrors('title');
    }

    public function test_rejection_of_long_title()
    {
        $data = Book::factory()->make(['Titulo' => str_repeat('A', 41)])->toArray();

        $response = $this->post(route('books.store'), $data);

        $response->assertSessionHasErrors('title');
    }

    public function test_rejection_of_long_publisher()
    {
        $data = ['publisher' => str_repeat('A', 41), 'title' => 'Title'];

        $response = $this->post(route('books.store'), $data);

        $response->assertSessionHasErrors('publisher');
    }

    public function test_requirement_of_edition_to_be_integer_and_min_one()
    {
        $data = Book::factory()->make(['edition' => 0])->toArray();

        $response = $this->post(route('books.store'), $data);

        $response->assertSessionHasErrors('edition');
    }

    public function test_requirement_of_publication_year_to_be_four_digits()
    {
        $data = Book::factory()->make(['publicationYear' => 22])->toArray();

        $response = $this->post(route('books.store'), $data);

        $response->assertSessionHasErrors('publicationYear');
    }

    public function test_requirement_of_price_to_be_numeric_and_non_negative()
    {
        $data = Book::factory()->make(['price' => -10])->toArray();

        $response = $this->post(route('books.store'), $data);

        $response->assertSessionHasErrors('price');
    }

    public function test_author_existence_rule()
    {
        $data = ['authorIds' => [999], 'title' => 'Title'];

        $response = $this->post(route('books.store'), $data);

        $response->assertSessionHasErrors('authorIds');
    }

    public function test_subject_existence_rule()
    {
        $data = ['subjectIds' => [999], 'title' => 'Title'];

        $response = $this->post(route('books.store'), $data);

        $response->assertSessionHasErrors('subjectIds');
    }
}
