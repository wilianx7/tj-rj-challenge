<?php

namespace Feature;

use App\Models\Author;
use App\Models\Book;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthorControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_authors_listing()
    {
        Author::factory()->count(3)->create();

        $response = $this->get(route('authors.index'));

        $response->assertStatus(200);
        $response->assertSeeText(Author::first()->Nome);
    }

    public function test_author_show()
    {
        $author = Author::factory()->create();

        $response = $this->get(route('authors.show', $author->CodAu));

        $response->assertStatus(200);
        $response->assertSeeText($author->Nome);
    }

    public function test_author_creation()
    {
        $data = ['name' => 'Autor de Teste'];

        $response = $this->post(route('authors.store'), $data);

        $response->assertRedirect(route('authors.index'));
        $this->assertDatabaseHas('Autor', ['Nome' => $data['name']]);
    }

    public function test_requires_name_to_create_author()
    {
        $response = $this->post(route('authors.store'), []);

        $response->assertSessionHasErrors('name');
    }

    public function test_author_update()
    {
        $author = Author::factory()->create();

        $data = ['name' => 'Autor Atualizado'];

        $response = $this->put(route('authors.update', $author->CodAu), $data);

        $response->assertRedirect(route('authors.index'));
        $this->assertDatabaseHas('Autor', ['Nome' => $data['name']]);
    }

    public function test_author_with_books_deletion()
    {
        $book = Book::factory()->create();
        $author = Author::factory()->create();

        $author->books()->attach($book);

        $author->refresh();

        $this->assertCount(1, $author->books);

        $response = $this->delete(route('authors.destroy', $author->CodAu));

        $response->assertRedirect(route('authors.index'));
        $this->assertDatabaseMissing('Autor', ['CodAu' => $author->CodAu]);
        $this->assertDatabaseHas('Livro', ['Codl' => $book->Codl]);
    }
}
