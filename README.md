# 📚 Projeto de Biblioteca - Laravel

Este projeto foi desenvolvido como parte de um desafio técnico, com foco em **Laravel**, **TDD** e boas práticas de desenvolvimento.  
O sistema gerencia **Livros (Books)**, **Autores (Authors)** e **Assuntos (Subjects)**, incluindo relacionamentos entre eles.

---

## 🚀 Funcionalidades

- CRUD completo para:
    - Livros
    - Autores
    - Assuntos
- Relacionamentos **N:N** entre:
    - Livros ↔ Autores
    - Livros ↔ Assuntos
- Validações utilizando **DTOs** (`laravel-data`).
- Testes automatizados com **PHPUnit** seguindo abordagem **TDD**.
- **Seeders** para popular a base de dados com exemplos prontos.
- Layouts em **Blade + TailwindCSS**.
- Relatórios do sistema podem ser:
    - **Visualizados em tela**
    - **Exportados em PDF** (via **barryvdh/laravel-dompdf**)
    - **Exportados em Excel** (via **maatwebsite/excel**)

---

## 🛠️ Tecnologias Utilizadas

- **PHP 8.2**
- **Laravel 12**
- **MySQL**
- **Laravel Data (DTOs)**
- **TailwindCSS**
- **PHPUnit** (Testes)
- **barryvdh/laravel-dompdf** (Exportação PDF)
- **maatwebsite/excel** (Exportação Excel)

---

## 📂 Estrutura Principal

```
app/
 ├── Actions/
 │    ├── Author/
 │    │    ├── CreateOrUpdateAuthorAction
 │    │    └── DeleteAuthorAction
 │    ├── Book/
 │    │    ├── CreateOrUpdateBookAction
 │    │    └── DeleteBookAction
 │    ├── Subject/
 │    │    ├── CreateOrUpdateSubjectAction
 │    │    └── DeleteSubjectAction
 ├── DTOs/
 │    ├── AuthorDTO.php
 │    ├── SubjectDTO.php
 │    └── BookDTO.php
 ├── Exports/
 │    ├── ReportExcelExport.php
 ├── Http/Controllers/
 │    ├── AuthorController.php
 │    ├── SubjectController.php
 │    ├── BookController.php
 │    └── ReportController.php
 ├── Models/
 │    ├── Author.php
 │    ├── Subject.php
 │    ├── Book.php
 └──    └── Report.php
 
 
 resources/views/
 ├── authors/
 │    ├── create.blade.php
 │    ├── edit.blade.php
 │    ├── index.blade.php
 │    └── show.blade.php
 ├── books/
 │    ├── create.blade.php
 │    ├── edit.blade.php
 │    ├── index.blade.php
 │    └── show.blade.php
 ├── subjects/
 │    ├── create.blade.php
 │    ├── edit.blade.php
 │    ├── index.blade.php
 │    └── show.blade.php
 ├── reports/
 │    ├── books.blade.php
 │    └── books_pdf.blade.php
 ├── layouts/
 ├──  └── app.blade.php
 └── home.blade.php
      
      
database/
 ├── factories/
 │    ├── AuthorFactory.php  
 │    ├── BookFactory.php  
 │    └── SubjectFactory.php  
 ├── migrations/
 └── seeders/
      ├── AuthorSeeder.php
      ├── SubjectSeeder.php
      ├── BookSeeder.php
      └── DatabaseSeeder.php
```

---

## ⚙️ Como Executar o Projeto

### 1. Clonar o repositório
```bash
git clone https://github.com/seu-usuario/nome-do-repo.git
cd nome-do-repo
```

### 2. Instalar dependências
```bash
composer install
```

### 3. Configurar o ambiente
```bash
cp .env.example .env
php artisan key:generate
```

Edite o arquivo `.env` para configurar o banco de dados.

### 4. Rodar as migrations e seeders
```bash
php artisan migrate --seed
```

As **seeders** irão criar uma base de dados inicial com livros, autores, assuntos e seus relacionamentos.

### 5. Rodar o servidor
```bash
php artisan serve
```

---

## ✅ Testes

Os testes foram escritos com **PHPUnit** e podem ser executados via:

```bash
php artisan test
```

Incluem:

- Testes de **CRUD** para Authors, Subjects e Books.
- Testes de **validação** com base nos DTOs.
- Testes de **relacionamentos** (muitos-para-muitos).
- Testes de **edição e remoção** de Books com relacionamentos.

---

## 📊 Base de Dados de Exemplo (Seeders)

As seeders criam automaticamente:

- **Autores**: 15 autores com nomes randômicos.
- **Assuntos**: 15 assuntos com descrições randômicas.
- **Livros**: 15 livros com dados randômicos e associados a múltiplos autores e múltiplos assuntos.

---

## 📑 Relatórios

O sistema permite gerar relatórios de livros (agrupados por autor) e seus relacionamentos:

- Visualização em tela
- Exportação em **PDF** usando `barryvdh/laravel-dompdf`
- Exportação em **Excel** usando `maatwebsite/excel`

---

![image](https://github.com/user-attachments/assets/8d1d9781-e4be-4b9d-a643-452f2c9e6043)


![image](https://github.com/user-attachments/assets/fb0fc7aa-533b-4ca6-ae4e-f1a1aa3b8280)


![image](https://github.com/user-attachments/assets/91e6a2df-f0a9-4dc0-8c8f-d2411c7cc317)


![image](https://github.com/user-attachments/assets/de12cd25-4a74-4f0d-82fe-83d7208eead7)


![image](https://github.com/user-attachments/assets/9dae89c6-2fc5-449d-9733-ea2d96fa32aa)


![image](https://github.com/user-attachments/assets/b8ba185e-47ef-419e-9042-f6620584b489)


![image](https://github.com/user-attachments/assets/dbc7c3df-bfcd-4b3e-9e84-bd7291e28dff)
