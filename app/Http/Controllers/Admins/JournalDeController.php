<?php

namespace App\Http\Controllers\Admins;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use App\Traits\HasRolePermission;
use App\Exports\JournalDeExport;
use Maatwebsite\Excel\Facades\Excel;
use OpenSpout\Writer\XLSX\Writer;
use OpenSpout\Writer\XLSX\Options;
use OpenSpout\Common\Entity\Row;
use OpenSpout\Common\Entity\Cell;
use OpenSpout\Common\Entity\Style\Style;
use Symfony\Component\HttpFoundation\StreamedResponse;

class JournalDeController extends Controller
{
    use HasRolePermission;

    public function __construct()
    {
        $this->applyRolePermissions('Journal Detail');
    }
    public function index(Request $request)
    {
        // if ($request->ajax()) {
        //     set_time_limit(0);
        //     ini_set('memory_limit', '512M');
        //     $db = DB::connection('pgsql');
        //     // Base query with filters
        //     $query = self::getData($request);
        //     // Total records (cached for 60 seconds)
        //     // $recordsTotal = Cache::remember(
        //     //     'mkt_journal_total_records',
        //     //     60,
        //     //     function () use ($db) {
        //     //         return $db->table('MKT_JOURNAL')->count();
        //     //     }
        //     // );
        //     $recordsTotal = (clone $query)->count();
        //     // Filtered records
        //     $recordsFiltered = (clone $query)->count();
        //     // DataTables pagination
        //     $start = max(0, (int) $request->input('start', 0));
        //     $limit = (int) $request->input('length', 10);
        //     if ($limit <= 0) {
        //         $limit = 10;
        //     }

        //     $limit = min($limit, 100);
        //     // Get only current page
        //     $data = (clone $query)->orderByDesc('ID')->offset($start)->limit($limit)->get();
        //     return response()->json([
        //         'draw'            => (int) $request->input('draw'),
        //         'recordsTotal'    => $recordsTotal,
        //         'recordsFiltered' => $recordsFiltered,
        //         'data'            => $data,
        //     ]);
        // }

        if ($request->ajax()) {
            set_time_limit(0);
            ini_set('memory_limit', '512M');

            $query = self::getData($request);

            // recordsTotal: តាម filter (គ្មាន search) cache 5 នាទី
            $filterKey = 'mkt_journal_count_' . md5(json_encode(
                $request->except(['draw', 'start', 'length', '_', 'order', 'columns', 'search'])
            ));
            $recordsTotal = Cache::remember($filterKey, 300, fn () => (clone $query)->reorder()->count());

            $searchValue = trim((string) $request->input('search.value', ''));
            $filteredQuery = clone $query;

            if ($searchValue !== '') {
                // escape wildcard ដែល user វាយ
                $escaped = addcslashes($searchValue, '%_\\');
                $like    = "%{$escaped}%";
                $prefix  = "{$escaped}%";

                $filteredQuery->where(function ($q) use ($like, $prefix, $searchValue) {
                    // ID / Reference: prefix match (លឿនជាង ហើយអាចប្រើ index)
                    $q->whereRaw('CAST("ID" AS TEXT) ILIKE ?', [$prefix])
                    ->orWhere('Reference', 'ILIKE', $prefix)
                    ->orWhere('CategoryID', 'ILIKE', $prefix);

                    // Amount: ស្វែងរកតែពេល user វាយជាលេខ
                    if (is_numeric(str_replace(',', '', $searchValue))) {
                        $q->orWhereRaw('CAST("Amount" AS TEXT) LIKE ?', [$prefix]);
                    }
                });

                // cache count របស់ search ខ្លីៗ (60s)
                $searchKey = $filterKey . '_s_' . md5($searchValue);
                $recordsFiltered = Cache::remember($searchKey, 60, fn () => (clone $filteredQuery)->reorder()->count());
            } else {
                $recordsFiltered = $recordsTotal;
            }

            $start = max(0, (int) $request->input('start', 0));
            $limit = min(max((int) $request->input('length', 10), 1), 100);

            $data = $filteredQuery->orderByDesc('ID')->offset($start)->limit($limit)->get();

            return response()->json([
                'draw'            => (int) $request->input('draw'),
                'recordsTotal'    => $recordsTotal,
                'recordsFiltered' => $recordsFiltered,
                'data'            => $data,
            ]);
        }

        $branch = DB::connection('pgsql')->table('MKT_BRANCH')->select('ID', 'Description', 'LocalDescription')->get();
        return view('journal-de.index', compact('branch'));
    }

    public static function getData($request)
    {
        $fromDate = $request->filled('from_date') ? Carbon::createFromFormat('d-m-Y', $request->from_date)->toDateString() : now()->startOfMonth()->toDateString();
        $toDate = $request->filled('to_date') ? Carbon::createFromFormat('d-m-Y', $request->to_date)->addDay()->toDateString() : now()->endOfMonth()->addDay()->toDateString();
        $query = DB::connection('pgsql')->table('MKT_JOURNAL');
        if ($request->filled('branch_id')) {
            $query->where('Branch', $request->branch_id);
        }
        if ($request->filled('module')) {
            $query->where('Module', $request->module);
        }
        if ($request->filled('category')) {
            $query->where('CategoryID', $request->category);
        }
        $query->where('TransactionDate', '>=', $fromDate)->where('TransactionDate', '<', $toDate);
        return $query;
    }
    public function download(Request $request)
    {
        // set_time_limit(0);
        // ini_set('memory_limit', '1024M');
        // $query = self::getData($request);
        // // រាប់លឿន: ឈប់ត្រឹម 100,001
        // $over = (clone $query)->reorder()->limit(100001)->get(['ID'])->count() > 100000;
        // if ($over) {
        //     return back()->with('error', 'ទិន្នន័យលើស 100,000 rows។ សូមបង្រួម filter (កាលបរិច្ឆេទ/សាខា) មុន export។');
        // }

        // $filename = 'journal_de_report_' . now()->format('Ymd_His') . '.xlsx';
        // return Excel::download(new JournalDeExport($query), $filename);

        
        // set_time_limit(0);
        // ini_set('memory_limit', '1024M');
        // $query    = self::getData($request);   // query builder, no ->get()
        // $filename = 'journal_de_report_' . now()->format('Ymd_His') . '.xlsx';
        // return Excel::download(new JournalDeExport($query), $filename);

        
        set_time_limit(0);
        ini_set('memory_limit', '2048M');

        $query    = self::getData($request);
        $filename = 'journal_de_report_' . now()->format('Ymd_His') . '.xlsx';

        return Excel::download(new JournalDeExport($query), $filename);
    }
}