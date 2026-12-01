<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromGenerator;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;
use Maatwebsite\Excel\Concerns\WithHeadings;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;

class JournalDeExport implements FromGenerator, WithHeadings, WithColumnFormatting
{
    protected $query;

    public function __construct($query)
    {
        $this->query = $query;
    }

    public function generator(): \Generator
    {
        // cursor() រត់ query តែម្តង ហើយអានម្តងមួយ row (memory ទាប)
        foreach ($this->query->reorder()->orderBy('ID', 'desc')->cursor() as $row) {
            yield [
                $row->Branch,
                $row->TransactionDate,
                (string) $row->ID,
                $row->Description,
                $row->CategoryID,
                $row->GL_KEYS,
                $row->Currency,
                $row->DebitCredit,
                (float) $row->Amount,
                (float) $row->PrevBalance,
                $row->Module,
                $row->Transaction,
                (string) $row->Reference,
                (float) $row->LCYAmount,
                (float) $row->LCYPrevBalance,
                (string) $row->UserReference,
                (string) $row->Account,
                (string) $row->CustomerID,
                $row->Status,
                $row->Inputter,
                $row->Createdon,
                $row->Authorizer,
                $row->Authorizeon,
            ];
        }
    }

    public function headings(): array
    {
        return [
            'Branch', 'TransactionDate', 'ID', 'Description', 'CategoryID',
            'GL_KEYS', 'Currency', 'DebitCredit', 'Amount', 'PrevBalance',
            'Module', 'Transaction', 'Reference', 'LCYAmount', 'LCYPrevBalance',
            'UserReference', 'Account', 'CustomerID', 'Status', 'Inputter',
            'Createdon', 'Authorizer', 'Authorizeon',
        ];
    }

    public function columnFormats(): array
    {
        return [
            // ចំនួនទឹកប្រាក់: #,##0.00
            'I' => NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1,
            'J' => NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1,
            'N' => NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1,
            'O' => NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1,
            // ID ជាអក្សរ ការពារ 1.23E+15
            'C' => NumberFormat::FORMAT_TEXT,
            'M' => NumberFormat::FORMAT_TEXT,
            'P' => NumberFormat::FORMAT_TEXT,
            'Q' => NumberFormat::FORMAT_TEXT,
            'R' => NumberFormat::FORMAT_TEXT,
        ];
    }
}