<!DOCTYPE html>
<html lang="pt-BR">
    <head>
        <meta charset="UTF-8">

        <title>Relatório de Livros por Autor</title>

        <style>
            body {
                font-family: DejaVu Sans, sans-serif;
                font-size: 12px;
                color: #333;
            }

            h2 {
                text-align: center;
                margin-bottom: 20px;
            }

            table {
                width: 100%;
                border-collapse: collapse;
                margin-bottom: 20px;
            }

            th, td {
                border: 1px solid #444;
                padding: 6px 8px;
                text-align: left;
            }

            th {
                background-color: #eee;
            }

            .autor {
                background-color: #f5f5f5;
                font-weight: bold;
                font-size: 13px;
            }

            .valor {
                text-align: right;
            }
        </style>
    </head>

    <body>
        <h2>Relatório de Livros por Autor</h2>

        @php
            $currentAuthor = null;
        @endphp

        @foreach($data as $row)
            @if ($currentAuthor !== $row->author_name)
                @if ($currentAuthor !== null)
                    </tbody>
        </table>
        @endif

        <div class="autor">Autor: {{ $row->author_name }}</div>

        <table>
            <thead>
            <tr>
                <th>Título</th>
                <th>Editora</th>
                <th>Edição</th>
                <th>Ano</th>
                <th>Valor (R$)</th>
                <th>Assuntos</th>
            </tr>
            </thead>
            <tbody>

            @php
                $currentAuthor = $row->author_name;
            @endphp
            @endif

            <tr>
                <td>{{ $row->book_title }}</td>
                <td>{{ $row->book_publisher }}</td>
                <td>{{ $row->book_edition }}</td>
                <td>{{ $row->book_publication_year }}</td>
                <td class="valor">{{ number_format($row->book_price, 2, ',', '.') }}</td>
                <td>{{ $row->book_subjects }}</td>
            </tr>

            @endforeach

            @if ($currentAuthor !== null)
            </tbody>
        </table>
        @endif
    </body>
</html>
