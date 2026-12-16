<?php

namespace App\Exports;
use Illuminate\Support\Collection; 
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;

class CaseExport implements FromCollection, WithHeadings, ShouldAutoSize
{
    protected $caseList;

    public function __construct(Collection $caseList)
    {
        $this->caseList = $caseList;
    }

    public function collection()
    {
        return $this->caseList;
    }

    public function headings(): array
    {
        return [
            'Category',
            'GR Case No',
            'District',
            'Thana',
            'Case Number',
            'Case Date',
            'Client Name',
            'Other Side',
            'Court Name',
            'Mobile No',
            'Next Date',
            'Status',
            'Fixed For',
        ];
    }
}
