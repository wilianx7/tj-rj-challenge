<?php

namespace Feature;

use App\Models\Book;
use App\Models\Subject;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SubjectControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_subjects_listing()
    {
        Subject::factory()->count(3)->create();

        $response = $this->get(route('subjects.index'));

        $response->assertStatus(200);
        $response->assertSeeText(Subject::first()->Descricao);
    }

    public function test_subject_show()
    {
        $subject = Subject::factory()->create();

        $response = $this->get(route('subjects.show', $subject->CodAs));

        $response->assertStatus(200);
        $response->assertSeeText($subject->Descricao);
    }

    public function test_subject_creation()
    {
        $data = ['description' => 'Ficção'];

        $response = $this->post(route('subjects.store'), $data);

        $response->assertRedirect(route('subjects.index'));
        $this->assertDatabaseHas('Assunto', ['Descricao' => $data['description']]);
    }

    public function test_requires_description_to_create_subject()
    {
        $response = $this->post(route('subjects.store'), []);

        $response->assertSessionHasErrors('description');
    }

    public function test_subject_update()
    {
        $subject = Subject::factory()->create();

        $data = ['description' => 'Assunto Atualizado'];

        $response = $this->put(route('subjects.update', $subject->CodAs), $data);

        $response->assertRedirect(route('subjects.index'));
        $this->assertDatabaseHas('Assunto', ['Descricao' => $data['description']]);
    }

    public function test_subject_with_books_deletion()
    {
        $book = Book::factory()->create();
        $subject = Subject::factory()->create();

        $subject->books()->attach($book);

        $subject->refresh();

        $this->assertCount(1, $subject->books);

        $response = $this->delete(route('subjects.destroy', $subject->CodAs));

        $response->assertRedirect(route('subjects.index'));
        $this->assertDatabaseMissing('Assunto', ['CodAs' => $subject->CodAs]);
        $this->assertDatabaseHas('Livro', ['Codl' => $book->Codl]);
    }
}
