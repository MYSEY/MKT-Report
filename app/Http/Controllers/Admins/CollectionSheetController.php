<?php

namespace App\Http\Controllers\Admins;

use App\Http\Controllers\Controller;
use Carbon\Carbon; // នៅលើកំពូលឯកសារ
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Exports\CollectionSheetExport;
use Maatwebsite\Excel\Facades\Excel;
use App\Traits\HasRolePermission;

use OpenSpout\Writer\XLSX\Writer;
use OpenSpout\Writer\XLSX\Options;
use OpenSpout\Common\Entity\Row;
use OpenSpout\Common\Entity\Cell;
use OpenSpout\Common\Entity\Style\Style;
use Symfony\Component\HttpFoundation\StreamedResponse;
class CollectionSheetController extends Controller
{
    use HasRolePermission;

    public function __construct()
    {
        $this->applyRolePermissions('Collection Sheet');
    }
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
                    $q->whereRaw('CAST("RS"."ID" AS TEXT) ILIKE ?', ["%{$searchValue}%"])
                        ->orWhere('RS.Branch', 'ILIKE', "%{$searchValue}%")
                        ->orWhere('RS.LoanID', 'ILIKE', "%{$searchValue}%");
                });
            }

            $recordsFiltered = (clone $filteredQuery)->count();
            $start  = max(0, (int) $request->input('start', 0));
            $length = (int) $request->input('length', 10);
            $maxAll = 20000;

            $dataQuery = (clone $filteredQuery)->orderBy('RS.ID');

            if ($length === -1) {
                $data = $dataQuery->limit($maxAll)->get();
            } else {
                $limit = min(max($length, 1), 100);
                $data  = $dataQuery->offset($start)->limit($limit)->get();
            }
            return response()->json([
                'draw'            => (int) $request->input('draw'),
                'recordsTotal'    => $recordsTotal,
                'recordsFiltered' => $recordsFiltered,
                'data'            => $data,
            ]);
        }
        $branch = DB::connection('pgsql')->table('MKT_BRANCH')->select('ID', 'Description', 'LocalDescription')->get();
        return view('collection-sheet.index', compact('branch'));
    }

    public static function getDatas($request)
    {
        $fromDate = $request->filled('from_date') ? Carbon::parse($request->input('from_date'))->toDateString() : now()->startOfMonth()->toDateString();
        $toDateExclusive = $request->filled('to_date') ? Carbon::parse($request->input('to_date'))->addDay()->toDateString() : now()->addMonthNoOverflow()->startOfMonth()->toDateString();
        $query = DB::connection('pgsql')
            ->table('MKT_REP_SCHEDULE as RS')
            ->leftJoin('MKT_LOAN_CONTRACT as LC', 'RS.LoanID', '=', 'LC.ID')
            ->select([
                'RS.ID',
                'RS.Branch',
                'RS.LoanID',
                'RS.CollectionDate',
                'RS.Principal',
                'RS.Interest',
                'RS.Charge',
                'RS.Balance',
                'LC.Currency',
            ])
        ->where('RS.CollectionDate', '>=', $fromDate)
        ->where('RS.CollectionDate', '<', $toDateExclusive);

        if ($request->filled('branch_id') && $request->branch_id !== 'ALL') {
            $query->where('RS.Branch', $request->branch_id);
        }

        return $query;
    }

    public function download(Request $request)
    {
        // set_time_limit(0);
        // ini_set('memory_limit', '512M');
        // $query = self::getDatas($request);
        // $filename = 'collection_sheet_' . now()->format('Ymd_His') . '.xlsx';
        // return Excel::download(new CollectionSheetExport($query), $filename);
        
        set_time_limit(0);
        ini_set('memory_limit', '512M');

        $query    = self::getDatas($request);
        $filename = 'collection_sheet_' . now()->format('Ymd_His') . '.xlsx';

        return new StreamedResponse(function () use ($query) {
            while (ob_get_level() > 0) {
                ob_end_clean();
            }

            // Default style សម្រាប់ទាំងឯកសារ: Arial Narrow 11
            $options = new Options();
            $options->DEFAULT_ROW_STYLE = (new Style())->setFontName('Arial Narrow')->setFontSize(11);

            // ទទឹង column (ជាជម្រើស)
            $options->setColumnWidth(18, 1);   // A: LoanContract
            $options->setColumnWidth(16, 2);   // B: Repayment_Date
            $options->setColumnWidth(14, 3, 5); // C-E: Principal, Interest, Charge
            $options->setColumnWidth(10, 6, 7); // F-G: Branch, Currency

            $writer = new Writer($options);
            $writer->openToFile('php://output');

            $base  = (new Style())->setFontName('Arial Narrow')->setFontSize(11);
            $money = (new Style())->setFontName('Arial Narrow')->setFontSize(11)->setFormat('#,##0.00');

            $writer->addRow(Row::fromValues(
                ['LoanContract', 'Repayment_Date', 'Principal', 'Interest', 'Charge', 'Branch', 'Currency']
            ));

            foreach ($query->reorder()->orderBy('RS.ID')->cursor() as $r) {
                $writer->addRow(new Row([
                    Cell::fromValue((string) $r->LoanID, $base),
                    Cell::fromValue((string) $r->CollectionDate, $base),
                    Cell::fromValue((float) $r->Principal, $money),
                    Cell::fromValue((float) $r->Interest, $money),
                    Cell::fromValue((float) $r->Charge, $money),
                    Cell::fromValue((string) $r->Branch, $base),
                    Cell::fromValue((string) $r->Currency, $base),
                ]));
            }
            $writer->close();
        }, 200, [
            'Content-Type'        => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
            'Cache-Control'       => 'no-store',
            'X-Accel-Buffering'   => 'no',
        ]);
    }
}
