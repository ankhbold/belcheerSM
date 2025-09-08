<?php

namespace App\Reports;

use Illuminate\Support\Facades\Log;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\FromCollection;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromQuery;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpParser\Node\Stmt\Foreach_;

class BaseLayersReport implements FromQuery, WithHeadings, ShouldAutoSize, WithTitle, WithStyles, WithMapping
{
    use Exportable;

    protected $company_person_id = null;
    protected $selectedSeason = null;
    protected $reportSeason = null;
    protected $counter = 0;

    public function __construct()
    {
        $this->counter = 0;
    }

    public function query()
    {
        return DB::table('pasture.ps_base_layers as pbl')
                    ->join('pasture.ps_layer_attribute_value as plav', 'pbl.id', '=', 'plav.geom_id')
                    ->join('codelists.cl_attribute as ca', 'plav.attribute_id', '=', 'ca.id')
                    ->leftJoin('codelists.cl_layer_code_classify as clcc', 'pbl.layer_code_classify_id', '=', 'clcc.id')
                    ->leftJoin('codelists.cl_layer_type as clt', 'pbl.layer_type_id', '=', 'clt.id')
                    ->select('pbl.id', 'pbl.name as base_layer_name', 'clt.name as layer_type', 'clcc.name as layer_code_classify', 'pbl.area_m2', 'plav.attr_value', 'ca.name as attr_name')
                    ->orderBy('pbl.id');
    }

    public function title(): string
    {
        return 'Тайлан';
    }
    
    public function headings(): array
    {
        return [
            [' '],
            [date('Y-m-d'), '', "ОРОН ЗАЙН ДАВХАРГЫН ТАЙЛАН"],
            [' '],
            [
                trans('display.general_no'),
                trans('display.base_layer'),
                trans('display.layer'),
                trans('display.layer_code_classify'),
                trans('display.area_m2'),
                trans('display.attribute_value'),
                trans('display.attributes_name'),
            ]
        ];
    }

    public function map($row): array
    {
       
        return [
            ++$this->counter,
            $row->base_layer_name,
            $row->layer_type,
            $row->layer_code_classify,
            $row->area_m2,
            $row->attr_value,
            $row->attr_name,
        ];
    }

    public function styles(Worksheet $sheet)
    {
        $sheet->mergeCells('A2:B2');
        $sheet->mergeCells('C2:F2');

        $sheet->getStyle('A2:' . $sheet->getHighestColumn() . '2')->applyFromArray([
            'font' => [
                'bold' => true,
            ],
        ]);

        $sheet->getStyle('A4:' . $sheet->getHighestColumn() . '4')->applyFromArray([
            'font' => [
                'medium' => true,
            ],
            'fill' => [
                'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                'startColor' => [
                    'argb' => 'FFF3F4F6',
                ],
                'borders' => [
                    'allBorders' => [
                        'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_MEDIUM,

                    ],
                ]
            ]
        ]);

        $sheet->getStyle('A4:' . $sheet->getHighestColumn() . $sheet->getHighestRow())
            ->applyFromArray([
                'borders' => [
                    'allBorders' => [
                        'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                        'color' => ['argb' => 'FF000000'],
                    ],
                ]
            ]);

        $sheet->getStyle('A4:O4')
            ->getAlignment()
            ->setWrapText(true)
            ->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);

        for ($column = 'B'; $column <= 'O'; $column++) {
            $sheet->getColumnDimension($column)->setWidth(20);
        }
        $sheet->getColumnDimension('F')->setWidth(25);

        $sheet->getStyle($sheet->calculateWorksheetDimension())
            ->getAlignment()
            ->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);

    }


}