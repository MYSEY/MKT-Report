<?php

namespace App\Http\Controllers\Admins;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Carbon\Carbon;
use App\Exports\CurrencyExport;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\DB;

class CurrencyController extends Controller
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
                    $q->whereRaw('CAST("CDE"."ID" AS TEXT) ILIKE ?', ["%{$searchValue}%"])
                        ->orWhere('CDE.Branch', 'ILIKE', "%{$searchValue}%")
                        ->orWhere('CDE.BuyRate', 'ILIKE', "%{$searchValue}%")
                        ->orWhere('CDE.Currency', 'ILIKE', "%{$searchValue}%");
                });
            }

            $recordsFiltered = (clone $filteredQuery)->count();
            $start  = max(0, (int) $request->input('start', 0));
            $length = (int) $request->input('length', 10);
            $maxAll = 20000;
            $dataQuery = (clone $filteredQuery)->orderBy('CDE.ID');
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
        return view('currency.index');
    }

    public function download(Request $request)
    {
        $query = self::getDatas($request);
        $filename = 'currency_de_' .  now()->format('Ymd_His') . '.xlsx';
        return Excel::download(
            new CurrencyExport($query),
            $filename
        );
    }

    public static function getDatas($request)
    {
        $query = DB::connection('pgsql')
            ->table('MKT_CURRENCY_DE as CDE')
            ->select([
                'CDE.Branch',
                'CDE.Status',
                'CDE.Curr',
                'CDE.Inputter',
                'CDE.Createdon',
                'CDE.Authorizer',
                'CDE.Authorizeon',
                'CDE.ID',
                'CDE.Currency',
                'CDE.SystemDate',
                'CDE.BuyRate',
                'CDE.SellRate',
                'CDE.MidRate',
                'CDE.ReportingRate',
                'CDE.OtherRate1',
                'CDE.OtherRate2',
                'CDE.OtherRate3',
                'CDE.WFStatus'
            ]);
        return $query;
    }
}