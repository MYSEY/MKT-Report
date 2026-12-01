<?php

namespace App\Http\Controllers\Admins;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CommercialAccountController extends Controller
{
    public function index(Request $request){
        if ($request->ajax()) {
            $db = DB::connection('pgsql');
            // Base query with filters
            $query = self::getData($request);
            $recordsTotal = (clone $query)->count();
            // Filtered records
            $recordsFiltered = (clone $query)->count();
            // DataTables pagination
            $start = max(0, (int) $request->input('start', 0));
            $limit = (int) $request->input('length', 10);
            if ($limit <= 0) {
                $limit = 10;
            }

            $limit = min($limit, 100);
            // Get only current page
            $data = (clone $query)->orderByDesc('ID')->offset($start)->limit($limit)->get();
            return response()->json([
                'draw'            => (int) $request->input('draw'),
                'recordsTotal'    => $recordsTotal,
                'recordsFiltered' => $recordsFiltered,
                'data'            => $data,
            ]);
        }
        $branch = DB::connection('pgsql')->table('MKT_BRANCH')->select('ID', 'Description', 'LocalDescription')->get();
        return view('cbc.commercial_account', compact('branch'));
    }
}