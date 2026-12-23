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
use App\Jobs\ExportCollectionJob;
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
        $query = self::getDatas($request);
        $filename = 'collection_' . now()->format('Ymd_His') . '.csv';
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
        return response()->streamDownload(function () use ($query, $columns) {
            $handle = fopen('php://output', 'w');
            // UTF-8 BOM សម្រាប់ Excel
            fwrite($handle, "\xEF\xBB\xBF");
            fputcsv($handle, $columns);
            foreach (
                $query->reorder()->lazyById(2000, 'COL.ID', 'ID')
                as $record
            ) {
                $row = (array) $record;
                $values = [];
                foreach ($columns as $col) {
                    $values[] = $row[$col] ?? '';
                }
                fputcsv($handle, $values);
            }
            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Cache-Control' => 'no-cache, no-store',
            'X-Accel-Buffering' => 'no',
        ]);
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