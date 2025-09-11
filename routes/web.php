<?php

use App\Http\Controllers\AuthorController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\SubjectController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn() => view('home'))->name('home');

Route::resource('authors', AuthorController::class);

Route::resource('books', BookController::class);

Route::resource('subjects', SubjectController::class);

Route::get('reports', [ReportController::class, 'index'])->name('reports.index');
Route::get('reports/pdf', [ReportController::class, 'exportPdf'])->name('reports.pdf');
Route::get('reports/excel', [ReportController::class, 'exportExcel'])->name('reports.excel');
