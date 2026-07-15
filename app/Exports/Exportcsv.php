<?php
namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class Exportcsv implements FromCollection, WithHeadings, WithMapping
{
    protected $headings;
    protected $data;

    public function __construct(array $headings, array $data)
    {
        $this->headings = $headings;
        $this->data = $data;
    }

    public function headings(): array
    {
        return $this->headings;
    }

    public function collection()
    {
        return collect($this->data);
    }

    public function map($row): array
    {
        $mappedRow = [];
        foreach ($this->headings as $heading) {
            $mappedRow[] = $row[$heading] ?? 'N/A';
        }
        return $mappedRow;
    }
}
