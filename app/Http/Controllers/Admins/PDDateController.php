<?php

namespace App\Http\Controllers\Admins;

use App\Http\Controllers\Controller;
use Carbon\Carbon; // នៅលើកំពូលឯកសារ
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Exports\PDDateExport;
use Maatwebsite\Excel\Facades\Excel;
use OpenSpout\Writer\XLSX\Writer;
use OpenSpout\Writer\XLSX\Options;
use OpenSpout\Common\Entity\Row;
use OpenSpout\Common\Entity\Cell;
use OpenSpout\Common\Entity\Style\Style;
use Symfony\Component\HttpFoundation\StreamedResponse;

class PDDateController extends Controller
{
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $query = self::getDatas($request);
            // Total records after Branch filter, before Search
            $recordsTotal = (clone $query)->count();
            // Apply search separately
            $searchValue = trim((string) $request->input('search.value', ''));
            $filteredQuery = clone $query;
            if ($searchValue !== '') {
                $filteredQuery->where(function ($q) use ($searchValue) {
                    $q->whereRaw('CAST("PD"."ID" AS TEXT) ILIKE ?', ["%{$searchValue}%"])
                        ->orWhere('PD.Branch', 'ILIKE', "%{$searchValue}%")
                        ->orWhere('PD.LoanID', 'ILIKE', "%{$searchValue}%");
                });
            }

            $recordsFiltered = (clone $filteredQuery)->count();
            // Pagination
            $start = max(0, (int) $request->input('start', 0));
            $limit = (int) $request->input('length', 10);

            if ($limit <= 0) {
                $limit = 10;
            }

            $limit = min($limit, 100);
            $data = (clone $filteredQuery)->offset($start)->limit($limit)->orderBy('PD.ID')->get();
            return response()->json([
                'draw'            => (int) $request->input('draw'),
                'recordsTotal'    => $recordsTotal,
                'recordsFiltered' => $recordsFiltered,
                'data'            => $data,
            ]);
        }
        $branch = DB::connection('pgsql')->table('MKT_BRANCH')->select('ID', 'Description', 'LocalDescription')->get();
        return view('pd-date.index', compact('branch'));
    }

    public static function getDatas($request)
    {
        $query = DB::connection('pgsql')
        ->table('MKT_PD_DATE as PD')
        ->select([
            'PD.Branch',
            'PD.Status',
            'PD.Curr',
            'PD.Inputter',
            'PD.Createdon',
            'PD.Authorizer',
            'PD.Authorizeon',
            'PD.ID',
            'PD.PDID',
            'PD.DueDate',
            'PD.NumDayDue',
            'PD.ODStatus',
            'PD.TotODAmount',
            'PD.OutAmount',
            'PD.PrincipalDue',
            'PD.OutPriAmount',
            'PD.InterestDue',
            'PD.OutIntAmount',
            'PD.PenaltyDue',
            'PD.OutPenAmount',
            'PD.ChargeDue',
            'PD.OutChgAmount',
            'PD.NextRunDate',
            'PD.OutAmountAS',
            'PD.PrincipalDueAS',
            'PD.OutPriAmountAS',
            'PD.IntDueAmountAS',
            'PD.OutIntAmountAS',
            'PD.ChargeDueAS',
            'PD.OutChgAmountAS',
            'PD.PenaltyDueAS',
            'PD.OutPenAmountAS',
            'PD.VATDue',
            'PD.OutVATAmount',
            'PD.VATDueAS',
            'PD.OutVATAmountAS',
            'PD.WFStatus',
        ]);

        // Branch filter
        if ($request->filled('branch_id') && $request->branch_id !== 'ALL') {
            $query->where('PD.Branch', $request->branch_id);
        }
        return $query;
    }
    public function download(Request $request)
    {
        // set_time_limit(0);
        // ini_set('memory_limit', '1024M');
        // $query = self::getDatas($request);
        // $filename = 'pd_date_report_' . now()->format('Ymd_His') . '.xlsx';
        // return Excel::download(new PDDateExport($query), $filename);

        set_time_limit(0);
        ini_set('memory_limit', '512M');

        $query    = self::getDatas($request);
        $filename = 'pd_date_report_' . now()->format('Ymd_His') . '.xlsx';

        $headings = [
            'Branch', 
            'Status', 
            'Curr', 
            'Inputter', 
            'Createdon', 
            'Authorizer', 
            'Authorizeon',
            'ID', 
            'PDID', 
            'DueDate', 
            'NumDayDue', 
            'ODStatus', 
            'TotODAmount', 
            'OutAmount',
            'PrincipalDue', 
            'OutPriAmount', 
            'InterestDue', 
            'OutIntAmount', 
            'PenaltyDue',
            'OutPenAmount', 
            'ChargeDue', 
            'OutChgAmount', 
            'NextRunDate', 
            'OutAmountAS',
            'PrincipalDueAS', 
            'OutPriAmountAS', 
            'IntDueAmountAS', 
            'OutIntAmountAS',
            'ChargeDueAS', 
            'OutChgAmountAS', 
            'PenaltyDueAS', 
            'OutPenAmountAS', 
            'VATDue',
            'OutVATAmount', 
            'VATDueAS', 
            'OutVATAmountAS', 
            'WFStatus',
        ];

        // column ដែលជាចំនួនទឹកប្រាក់
        $moneyCols = [
            'TotODAmount', 
            'OutAmount', 
            'PrincipalDue', 
            'OutPriAmount', 
            'InterestDue',
            'OutIntAmount', 
            'PenaltyDue', 
            'OutPenAmount', 
            'ChargeDue', 
            'OutChgAmount',
            'OutAmountAS', 
            'PrincipalDueAS', 
            'OutPriAmountAS', 
            'IntDueAmountAS',
            'OutIntAmountAS', 
            'ChargeDueAS', 
            'OutChgAmountAS', 
            'PenaltyDueAS',
            'OutPenAmountAS', 
            'VATDue', 
            'OutVATAmount', 
            'VATDueAS', 
            'OutVATAmountAS',
        ];

        return new StreamedResponse(function () use ($query, $headings, $moneyCols) {
            while (ob_get_level() > 0) {
                ob_end_clean();
            }

            $options = new Options();
            $options->DEFAULT_ROW_STYLE = (new Style())->setFontName('Arial Narrow')->setFontSize(10);

            $writer = new Writer($options);
            $writer->openToFile('php://output');

            $base  = (new Style())->setFontName('Arial Narrow')->setFontSize(10);
            $bold  = (new Style())->setFontName('Arial Narrow')->setFontSize(10)->setFontBold();
            $money = (new Style())->setFontName('Arial Narrow')->setFontSize(10)->setFormat('#,##0.00');

            $writer->addRow(Row::fromValues($headings));

            foreach ($query->reorder()->orderBy('PD.ID')->cursor() as $r) {
                $cells = [];
                foreach ($headings as $col) {
                    $v = $r->$col ?? null;
                    if (in_array($col, $moneyCols, true)) {
                        $cells[] = Cell::fromValue((float) $v, $money);
                    } else {
                        $cells[] = Cell::fromValue($v === null ? '' : (string) $v, $base);
                    }
                }
                $writer->addRow(new Row($cells));
            }
            $writer->close();
            $writer->close();
        }, 200, [
            'Content-Type'        => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
            'Cache-Control'       => 'no-store',
            'X-Accel-Buffering'   => 'no',
        ]);
    }
}