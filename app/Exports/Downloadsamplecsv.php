<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\WithHeadings;

class Downloadsamplecsv implements WithHeadings
{
    protected $headings;

    public function __construct($headings = [])
    {
        $this->headings = $headings;
    }

    public function headings(): array
    {
        return $this->headings;
    }
}
