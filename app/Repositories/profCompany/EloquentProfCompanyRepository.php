<?php namespace App\Repositories\profCompany;

use App\Models\systemSettings\Codelist;
use App\Models\systemSettings\RoleUser as roleUserModel;
use App\Models\profCompany\ProfCompany as profCompany;
use App\Models\legal_entities\LegalEntities as LegalEntities;
use App\Repositories\profCompany\ProfCompanyRepository;
use App\Repositories\legalEntities\LegalEntities as LegalEntitiesRepository;
use App\Models\profCompany\ProfCompany as profCompanyModel;
// use profCompany\ProfCompany as ProfCompany;
use ConfigHelper;
use DB;
use DataTables;
use Yajra\DataTables\Html\Builder;
use Illuminate\Support\Facades\Auth;

class EloquentProfCompanyRepository implements ProfCompanyRepository {

	public function findProfCompany($id)
	{
		$profCompany = profCompany::where('id', $id)->get();
		$prof = $profCompany[0];
		return $prof;
	}
	public function find($id)
	{
		return LegalEntities::find($id);
	}

	public function all()
	{
		return profCompany::all();
	}

	public function create($input)
	{
		$person = LegalEntities::find($input['person_id']);

		$profCompany = new profCompany;

		$profCompany->person_id = @$person['person_id'];
		$profCompany->is_active = true;
		$profCompany->director = @$person['contact_first_name'];
		$profCompany->created_by = \Auth::user()->id;
		$profCompany->save();

		return $profCompany;
	}
	public function  saveProfCompany($input){
	
		// dd($input);
		$person = LegalEntities::find($input['person_id']);
		// dd($person);
		$profCompany = new profCompany;
		$profCompany->prof_company_id = @$person->person_id;
		$profCompany->is_active = true;
		// $profCompany->director_person_id = @$person->contact_first_name;
		// $profCompany->created_by = \Auth::user()->id;
		$profCompany->save();

		return $profCompany;
	}
    

	public function update($id, $input)
	{
		$legalentities = LegalEntities::find($id);

		$legalentities->person_register	 = @$input['company_register'];
		$legalentities->name = @$input['name'];
		$legalentities->contact_first_name = @$input['director'];
		$legalentities->save();

		$profCompany = profCompany::where('person_id', $id)->first();
		$profCompany->director = @$input['director'];
		$profCompany->save();
		return $profCompany;
	}

	public function getDatatableList($searchData)
    {
		$profCompany = profCompany::all();
		$whereConditions = [];

		if (!empty($search_registr)) {

			$whereConditions[] = "LOWER(bs_person.person_register) LIKE =";
			
			$search_registr = strtolower($search_registr) . "";
			$queryParams[] = $search_registr;
		}
		// $searchValue = $searchData->get('search_registr');
		
		
		// $query = LegalEntities::query()->select('person_register');
		// if (!empty($searchValue)) {
		// 	$query->where(function ($subQuery) use ($searchValue) {
		// 		$subQuery->where('person_register', 'like', '%' . $searchValue . '%');
		// 			// ->orWhere('layer_name', 'like', '%' . $searchValue . '%')
		// 			// ->orWhere('description', 'like', '%' . $searchValue . '%')
		// 			// ->orWhere('test_params', 'like', '%' . $searchValue . '%')
		// 			// ->orWhere('username', 'like', '%' . $searchValue . '%')
		// 			// ->orWhere('password', 'like', '%' . $searchValue . '%') 
		// 			// ->orWhere('token', 'like', '%' . $searchValue . '%')
		// 			// ->orWhere('is_wms', 'like', '%' . $searchValue . '%')
		// 			// ->orWhere('layer_type_id', 'like', '%' . $searchValue . '%')
		// 			// ->orWhere('person_id', 'like', '%' . $searchValue . '%');
		// 	});
		// }

		$qry = $profCompany;
		$data = Datatables::make($qry)

		->filter(function ($search_qry) use ($searchData) {
			if(@$searchData->get('search_name') && $searchData->get('search_name') != null)
			{
				$qry->whereRaw('person', function($person) use($searchData)
                {
                    $person->whereRaw('LOWER(bs_person.name) like ?', array('%'.mb_strtolower($searchData->get('search_name')).'%'));
                });
			}
            // if (@$searchData->get('search_registr') && $searchData->get('search_registr') != null) {
			// 	$search_qry->where(function ($person) use ($searchData) {
			// 		$person->whereRaw('LOWER(bs_person.person_register) like ?', ['%' . mb_strtolower($searchData->get('search_registr')) . '%']);
			// 	});
			// }
		})
		->editColumn('person_id', function($profCompany){
			return @$profCompany->person->person_register;
		})
		->editColumn('name', function($profCompany){
		
			return @$profCompany->person->name;
		})
		->editColumn('director_person_id', function ($profCompany) {
			return @$profCompany->director->first_name;
		})
		->editColumn('is_active', function($profCompany){
			if($profCompany->is_active == true){
				return 'Тийм';
			}
			else if($profCompany->is_active == false){
				return 'Үгүй';
			}
		})
        ->addColumn('action', function ($profCompany) {
			$actionHtml = "";
				$actionHtml .= '<a href="#" onclick="editProfStaffContainer('.$profCompany->id.')" class="btn btn-icon btn-sm">
									<svg class="w-4 h-4 text-green-600" aria-hprof_organisation_idden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 20 20">
										<path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 17v1a.97.97 0 0 1-.933 1H1.933A.97.97 0 0 1 1 18V5.828a2 2 0 0 1 .586-1.414l2.828-2.828A2 2 0 0 1 5.828 1h8.239A.97.97 0 0 1 15 2M6 1v4a1 1 0 0 1-1 1H1m13.14.772 2.745 2.746M18.1 5.612a2.086 2.086 0 0 1 0 2.953l-6.65 6.646-3.693.739.739-3.692 6.646-6.646a2.087 2.087 0 0 1 2.958 0Z"/>
									</svg>
								</a>';
				$actionHtml .= '<a href="#" onclick="deleteCompany(' . $profCompany->id . ')" class="btn btn-icon btn-sm">
									<svg class="w-4 h-4 text-red-600" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 18 20">
										<path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M1 5h16M7 8v8m4-8v8M7 1h4a1 1 0 0 1 1 1v3H6V2a1 1 0 0 1 1-1ZM3 5h12v13a1 1 0 0 1-1 1H4a1 1 0 0 1-1-1V5Z"/>
									</svg>
								</a>';
			return $actionHtml;
        })->rawColumns(['action', 'object', 'address', 'department'. 'street'])
        ->make(true);
        return $data;
    }

	public function delete($id)
	{
		$profCompany = profCompany::find($id);

		// $profCompany->roleUserModel()->delete();

		$profCompany->User_delete()->delete();

		return $profCompany->delete();
	}

	public function addHeatValue($id, $year, $month, $profCompanyData)
	{
		$heatData = ObjectValue::where('object_id', $id)->where('value_year', $year)->where('value_month', $month)->first();

		if(!$heatData)
		{
			$heatData = new ObjectValue;
		}

		$heatData->object_id = $id;
		$heatData->value_year = $year;
		$heatData->value_month = $month;
		$heatData->value_date = \Carbon\Carbon::now()->toDateString();
		$heatData->heat_value = @$profCompanyData->q;
		$heatData->save();

		return $heatData;
	}

	public function getJsonDataById($id)
	{
		$profCompany = @DB::select("select bu.*, public.st_asgeojson(geometry) as geom, cl.fill_color, cl.boundary_color from ghg_main.ghg_object_geom bu join codelists.cl_codelists cl on bu.object_purpose_type = cl.id where bu.id = $id")[0];

		return $profCompany;
	}

	public function getProCompanyByRegister($input)
	{
		$returnStatus = true;
    	$returnMessage = 'Амжилттай';
		$data = null;

		$register = $input['person_register'];
		$result = @DB::select("select spc.prof_company_id, bp.name, bp.person_register from base.sd_professional_company spc 
		join base.bs_person bp on spc.person_id = bp.person_id 
		where bp.person_register = '".$register."'")[0];
		if($result)
		{
			$data = $result;
		}else{
			$returnMessage = 'Мэргэжлийн байгууллага олдсонгүй!';
		}
		
		return array('status' => $returnStatus, 'message' => $returnMessage, 'data' => $data);
		
	}
	public function profCompanys()
    {
		$profCompanys = profCompanyModel::where('object_type', 602)->whereDoesntHave('heatingData', function($heatData) use($year, $month){
			$heatData->where('value_year', $year)->where('value_month', $month)->whereNotNull('heat_value');
		})->get();

        return $profCompanys;
    }
	public function positionCodeList()
    {
		$positionCodeList = Codelist::where('parent_id', 1)->get();

        return $positionCodeList;
    }
}
