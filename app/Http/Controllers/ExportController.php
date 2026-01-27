<?php

namespace App\Http\Controllers;

use App\Exports\BooksApiExport;
use Maatwebsite\Excel\Facades\Excel;

class ExportController extends Controller
{
    public function download()
    {
        return Excel::download(new BooksApiExport, 'books_api_export.xlsx');
    }
}
