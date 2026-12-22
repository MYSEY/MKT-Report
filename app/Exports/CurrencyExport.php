<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;

class CurrencyExport implements
    FromQuery,
    WithHeadings,
    WithMapping,
    WithColumnFormatting
{
    protected $query;

    public function __construct($query)
    {
        $this->query = $query;
    }

    public function query()
    {
        return $this->query->reorder()->orderBy('CDE.ID');
    }

    public function headings(): array
    {
        return [
            'Branch',
            'Status',
            'Curr',
            'Inputter',
            'Createdon',
            'Authorizer',
            'Authorizeon',
            'ID',
            'Currency',
            'SystemDate',
            'BuyRate',
            'SellRate',
            'MidRate',
            'ReportingRate',
            'OtherRate1',
            'OtherRate2',
            'OtherRate3',
            'WFStatus',
        ];
    }

    public function map($row): array
    {
        return [
            $row->Branch,
            $row->Status,
            $row->Curr,
            $row->Inputter,
            $row->Createdon,
            $row->Authorizer,
            $row->Authorizeon,
            $row->ID,
            $row->Currency,
            $row->SystemDate,
            $row->BuyRate,
            $row->SellRate,
            $row->MidRate,
            $row->ReportingRate,
            $row->OtherRate1,
            $row->OtherRate2,
            $row->OtherRate3,
            $row->WFStatus,
        ];
    }

    public function columnFormats(): array
    {
        return [
            
        ];
    }
}