<?php

namespace App\Exports;

use App\Models\Book;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithTitle;

class BooksSheet implements FromCollection, WithHeadings, WithMapping, WithTitle
{
    public function collection()
    {
        return Book::with('author')->get();
    }

    public function headings(): array
    {
        return ['ID', 'Title', 'Description', 'Author Name', 'Created At'];
    }

    public function map($book): array
    {
        return [
            $book->id,
            $book->title,
            $book->description,
            $book->author->name,
            $book->created_at,
        ];
    }

    public function title(): string
    {
        return 'Books';
    }
}
