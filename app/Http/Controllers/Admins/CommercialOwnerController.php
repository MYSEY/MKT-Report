<?php

namespace App\Http\Controllers\Admins;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use function Laravel\Prompts\select;

class CommercialOwnerController extends Controller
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
            $data = (clone $query)->offset($start)->limit($limit)->get();
            return response()->json([
                'draw'            => (int) $request->input('draw'),
                'recordsTotal'    => $recordsTotal,
                'recordsFiltered' => $recordsFiltered,
                'data'            => $data,
            ]);
        }
        $branch = DB::connection('pgsql')->table('MKT_BRANCH')->select('ID', 'Description', 'LocalDescription')->get();
        return view('cbc.commercial_owner', compact('branch'));
    }

    public static function getData($request)
    {
        $query = DB::connection('pgsql')
        ->table('MKT_LOAN_CONTRACT as LC')
        ->leftJoin('MKT_CUSTOMER as CU', 'LC.ContractCustomerID', '=', 'CU.ID')
        ->leftJoin('MKT_PROVINCE as P', 'CU.Province', '=', 'P.ID')
        ->leftJoin('MKT_DISTRICT as D', 'CU.District', '=', 'D.ID')
        ->leftJoin('MKT_COMMUNE as C', 'CU.Commune', '=', 'C.ID')
        ->leftJoin('MKT_VILLAGE as V', 'CU.Village', '=', 'V.ID')
        ->leftJoin('MKT_POSITION as POS', 'CU.Position', '=', 'POS.ID')
        ->select(
            'LC.ID as AccountNumber',
            'LC.LoanType',
            'CU.FirstNameEn as FirstNameENG',
            'CU.Gender',
            'CU.CompanyName as CompanyNameENG',
            'CU.Nationality',
            'CU.DateOfBirth',
            'CU.Email',
            'CU.Province as Province1',
            'CU.District as District1',
            'CU.Commune as Commune1',
            'CU.Village as Village1',
            'CU.IDType as IDType1',
            'CU.IDNumber as CompanyRegistrationNumber',
            'CU.IDNumber as IDNumber1',
            'CU.ExpiryDate as IDExpiryDate1',
            'CU.IDType2 as IDType2',
            'CU.IDNumber2 as IDNumber2',
            'CU.ExpiryDate2 as IDExpiryDate2',
            'CU.DateOfBirth as DateofBirthIncorporationDate',
            'CU.Nationality as Country1',
            'CU.Position',
            'P.Description as ProvinceNameENG',
            'D.Description as DistrictNameENG',
            'C.Description as CommuneNameENG',
            'V.Description as VillageNameENG',
            'POS.Description as PositionDescription'
        );
        return $query;
    }
}
