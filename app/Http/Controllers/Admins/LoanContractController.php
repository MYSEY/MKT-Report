<?php

namespace App\Http\Controllers\Admins;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Carbon\Carbon; // នៅលើកំពូលឯកសារ
use Illuminate\Support\Facades\DB;
use App\Exports\LoanContractExport;
use Maatwebsite\Excel\Facades\Excel;
use App\Traits\HasRolePermission;
use OpenSpout\Writer\XLSX\Writer;
use OpenSpout\Writer\XLSX\Options;
use OpenSpout\Common\Entity\Row;
use OpenSpout\Common\Entity\Cell;
use OpenSpout\Common\Entity\Style\Style;
use Symfony\Component\HttpFoundation\StreamedResponse;
class LoanContractController extends Controller
{
    use HasRolePermission;

    public function __construct()
    {
        $this->applyRolePermissions('Loan Contract');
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
                    $q->whereRaw('CAST("ID" AS TEXT) ILIKE ?', ["%{$searchValue}%"])
                        ->orWhere('Branch', 'ILIKE', "%{$searchValue}%")
                        ->where('LoanProduct', 'ILIKE', "%{$searchValue}%")
                        ->where('LoanAmount', 'ILIKE', "%{$searchValue}%")
                        ->where('LoanID', 'ILIKE', "%{$searchValue}%");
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
            $data = (clone $filteredQuery)->offset($start)->limit($limit)->orderBy('ID')->get();
            return response()->json([
                'draw'            => (int) $request->input('draw'),
                'recordsTotal'    => $recordsTotal,
                'recordsFiltered' => $recordsFiltered,
                'data'            => $data,
            ]);
        }
        $branch = DB::connection('pgsql')->table('MKT_BRANCH')->select('ID', 'Description', 'LocalDescription')->get();
        return view('loan-contract.index', compact('branch'));
    }

    public static function getDatas($request)
    {
        $query = DB::connection('pgsql')
        ->table('MKT_LOAN_CONTRACT');

        // Branch filter
        if ($request->filled('branch_id') && $request->branch_id !== 'ALL') {
            $query->where('Branch', $request->branch_id);
        }
        return $query;
    }
    public function download(Request $request)
    {
        // set_time_limit(0);
        // ini_set('memory_limit', '1024M');
        // $query = self::getDatas($request);
        // $filename = 'loan_contract_report_' . now()->format('Ymd_His') . '.xlsx';
        // return Excel::download(new LoanContractExport($query), $filename);

        set_time_limit(0);
        ini_set('memory_limit', '512M');

        $query    = self::getDatas($request);
        $filename = 'loan_contract_report_' . now()->format('Ymd_His') . '.xlsx';

        // Column លុយ (បន្ថែម/ដកតាមត្រូវការ)
        $moneyCols = [
            'Amount','Disbursed','OutstandingAmount','TotalInterest','AccrInterest',
            'AccrCurrentInt','AccrIntCurrMonth','AccrIntPreMonth','IntIncEarned','AccrIntPerDay',
            'Penalty','ApprovedAmount','FCYIntIncEarned','AssetPrice','DownPayment','VATInput',
            'VATOutputOnLoan','VATOutputOnDownPayment','TaxExpense','VATOutputCollected',
            'FairValue','NPV','LoanBalanceAS','OutstandingAmountAS','AIRAS','AIRCurrentAS',
            'SubAmount','InterestAndOtheramountOld',
        ];

        return new StreamedResponse(function () use ($query, $moneyCols) {
            while (ob_get_level() > 0) {
                ob_end_clean();
            }

            $options = new Options();
            $options->DEFAULT_ROW_STYLE = (new Style())->setFontName('Arial Narrow')->setFontSize(9);

            $writer = new Writer($options);
            $writer->openToFile('php://output');

            $base  = (new Style())->setFontName('Arial Narrow')->setFontSize(9);
            $bold  = (new Style())->setFontName('Arial Narrow')->setFontSize(9)->setFontBold();
            $money = (new Style())->setFontName('Arial Narrow')->setFontSize(9)->setFormat('General');

            $columns = null;
            foreach ($query->reorder()->orderBy('ID')->cursor() as $r) {
                $row = (array) $r;
                if ($columns === null) {
                    $columns = array_keys($row);
                    $writer->addRow(Row::fromValues($columns));   // ← បន្ថែម $bold
                }
                $cells = [];
                foreach ($columns as $col) {
                    $v = $row[$col] ?? null;
                    if ($v === null || $v === '') {
                        $cells[] = Cell::fromValue('', $base);
                    } elseif (in_array($col, $moneyCols, true)) {
                        $cells[] = Cell::fromValue((float) $v, $money);
                    } else {
                        $cells[] = Cell::fromValue((string) $v, $base);
                    }
                }
                $writer->addRow(new Row($cells));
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