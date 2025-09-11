<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (env('DB_CONNECTION') == 'sqlite') {
            return;
        }

        DB::statement("DROP VIEW IF EXISTS vw_reports");

        DB::statement("
            CREATE VIEW vw_reports AS
            SELECT
                authors.Nome AS author_name,
                books.Titulo AS book_title,
                books.Editora AS book_publisher,
                books.Edicao AS book_edition,
                books.AnoPublicacao AS book_publication_year,
                books.Valor AS book_price,
                GROUP_CONCAT(subjects.Descricao SEPARATOR ', ') AS book_subjects
            FROM Livro books
            INNER JOIN Livro_Autor la ON books.Codl = la.Livro_Codl
            INNER JOIN Autor authors ON la.Autor_CodAu = authors.CodAu
            INNER JOIN Livro_Assunto las ON books.Codl = las.Livro_Codl
            INNER JOIN Assunto subjects ON las.Assunto_codAs = subjects.codAs
            GROUP BY authors.Nome, books.Titulo, books.Editora, books.Edicao, books.AnoPublicacao, books.Valor
        ");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::statement("DROP VIEW IF EXISTS vw_reports");
    }
};
