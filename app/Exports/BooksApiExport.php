<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\WithMultipleSheets;

class BooksApiExport implements WithMultipleSheets
{
    public function sheets(): array
    {
        return [
            new AuthorsSheet,
            new BooksSheet,
        ];
    }
}
