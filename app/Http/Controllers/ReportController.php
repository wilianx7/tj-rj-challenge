<?php

namespace App\Http\Controllers;

use App\Exports\ReportExcelExport;
use App\Models\Report;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Response;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class ReportController extends Controller
{
    public function index(): View
    {
        $data = Report::paginate(10);

        return view('reports.books', compact('data'));
    }

    public function exportPdf(): Response
    {
        $data = Report::all();
        $pdf = Pdf::loadView('reports.books_pdf', compact('data'));

        return $pdf->download('relatorio_livros.pdf');
    }

    public function exportExcel(): BinaryFileResponse
    {
        return Excel::download(new ReportExcelExport(), 'relatorio_livros.xlsx');
    }
}
