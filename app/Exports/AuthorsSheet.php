<?php

namespace App\Exports;

use App\Models\Author;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithTitle;

class AuthorsSheet implements FromCollection, WithHeadings, WithTitle
{
    public function collection()
    {
        return Author::all(['id', 'name', 'bio', 'birth_date', 'books_count', 'created_at']);
    }

    public function headings(): array
    {
        return ['ID', 'Name', 'Bio', 'Birth Date', 'Books Count', 'Created At'];
    }

    public function title(): string
    {
        return 'Authors';
    }
}
