<?php

namespace App\Http\Controllers;

use App\Exports\BooksApiExport;
use Maatwebsite\Excel\Facades\Excel;

class ExportController extends Controller
{
    /**
     * @OA\Get(
     *     path="/export",
     *     summary="Exportar datos a Excel (XLSX)",
     *     tags={"Export"},
     *     security={{"bearerAuth":{}}},
     *
     *     @OA\Response(
     *         response=200,
     *         description="Archivo XLSX descargado",
     *
     *         @OA\Header(header="Content-Type", description="application/vnd.openxmlformats-officedocument.spreadsheetml.sheet", @OA\Schema(type="string"))
     *     )
     * )
     */
    public function download()
    {
        return Excel::download(new BooksApiExport, 'books_api_export.xlsx');
    }
}
