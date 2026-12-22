<?php

namespace App\Http\Controllers\Admins;

use App\Http\Controllers\Controller;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use OpenSpout\Writer\XLSX\Options;
use OpenSpout\Writer\XLSX\Writer;
use OpenSpout\Common\Entity\Style\Style;
use OpenSpout\Common\Entity\Row;
use OpenSpout\Common\Entity\Cell;
class CollectionController extends Controller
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
                    $q->whereRaw('CAST("COL"."ID" AS TEXT) ILIKE ?', ["%{$searchValue}%"])
                        ->orWhere('COL.Branch', 'ILIKE', "%{$searchValue}%")
                        ->orWhere('COL.Reference', 'ILIKE', "%{$searchValue}%")
                        ->orWhere('COL.CollectionType', 'ILIKE', "%{$searchValue}%")
                        ->orWhere('COL.AccountingType', 'ILIKE', "%{$searchValue}%")
                        ->orWhere('COL.LoanID', 'ILIKE', "%{$searchValue}%");
                });
            }

            $recordsFiltered = (clone $filteredQuery)->count();
            $start  = max(0, (int) $request->input('start', 0));
            $length = (int) $request->input('length', 10);
            $maxAll = 20000;

            $dataQuery = (clone $filteredQuery)->orderBy('COL.ID');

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
        return view('collection.index', compact('branch'));
    }
    public function download(Request $request)
    {
        set_time_limit(0);
        ini_set('memory_limit', '512M');
        $query = self::getDatas($request);
        $filename = 'collection_' . now()->format('Ymd_His') . '.xlsx';
        $columns = [
            'Branch',
            'Status',
            'Curr',
            'Inputter',
            'Createdon',
            'Authorizer',
            'Authorizeon',
            'ID',
            'LoanID',
            'Reference',
            'CollectionDate',
            'TransactionDate',
            'Amount',
            'CollectionType',
            'AccountingType',
            'IsPDCollection',
            'WFStatus',
        ];
        $moneyCols = ['Amount'];
        // Create temporary XLSX file
        $tempPath = tempnam(sys_get_temp_dir(), 'collection_');
        if ($tempPath === false) {
            throw new \RuntimeException('Cannot create temporary file.');
        }
        $tempFile = $tempPath . '.xlsx';
        rename($tempPath, $tempFile);
        try {
            $options = new Options();
            $writer = new Writer($options);
            $writer->openToFile($tempFile);
            // Styles
            $base = (new Style())->setFontName('Arial Narrow')->setFontSize(9);
            $bold = (new Style())->setFontName('Arial Narrow')->setFontSize(9)->setFontBold();
            $money = (new Style())->setFontName('Arial Narrow')->setFontSize(9)->setFormat('#,##0.00');
            // Header
            $writer->addRow(Row::fromValues($columns, $bold));
            // Stream database records
            foreach ($query->reorder()->orderBy('COL.ID')->cursor() as $record) {
                $row = (array) $record;
                $cells = [];
                foreach ($columns as $col) {
                    $value = $row[$col] ?? null;
                    if ($value === null || $value === '') {
                        $cells[] = Cell::fromValue('', $base);
                    } elseif (in_array($col, $moneyCols, true)) {
                        $cells[] = Cell::fromValue((float) $value, $money);
                    } else {
                        $cells[] = Cell::fromValue((string) $value, $base);
                    }
                }
                $writer->addRow(new Row($cells));
            }
            $writer->close();
        } catch (\Throwable $e) {
            if (isset($writer)) {
                try {
                    $writer->close();
                } catch (\Throwable $closeError) {
                    // Ignore secondary close error
                }
            }
            if (file_exists($tempFile)) {
                unlink($tempFile);
            }
            Log::error('Collection Excel Export Failed', [
                'message' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'trace' => $e->getTraceAsString(),
            ]);
            throw $e;
        }
        return response()->download($tempFile, $filename)->deleteFileAfterSend(true);
    }
    public static function getDatas($request)
    {
        $fromDate = $request->filled('from_date') ? Carbon::parse($request->input('from_date'))->toDateString() : now()->startOfMonth()->toDateString();
        $toDateExclusive = $request->filled('to_date') ? Carbon::parse($request->input('to_date'))->addDay()->toDateString(): now()->addMonthNoOverflow()->startOfMonth()->toDateString();
        $query = DB::connection('pgsql')
            ->table('MKT_COLLECTION as COL')
            ->select([
                'COL.ID',
                'COL.Branch',
                'COL.Status',
                'COL.Curr',
                'COL.Inputter',
                'COL.Createdon',
                'COL.Authorizer',
                'COL.Authorizeon',
                'COL.LoanID',
                'COL.Reference',
                'COL.CollectionDate',
                'COL.TransactionDate',
                'COL.Amount',
                'COL.CollectionType',
                'COL.AccountingType',
                'COL.IsPDCollection',
                'COL.WFStatus',
            ])
        ->where('COL.CollectionDate', '>=', $fromDate)
        ->where('COL.CollectionDate', '<', $toDateExclusive);
        if ($request->filled('branch_id') && $request->branch_id !== 'ALL') {
            $query->where('COL.Branch', $request->branch_id);
        }
        return $query;
    }
}
