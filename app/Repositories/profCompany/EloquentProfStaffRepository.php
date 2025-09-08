<?php namespace App\Repositories\profCompany;

use App\Models\position\Position as Position;
use App\Models\profCompany\ProfCompany as ProfCompany;
use App\Models\profCompany\ProfStaff as ProfStaff;
use App\Models\legal_entities\LegalEntities as LegalEntities;
use App\Models\position\Position as Positions;
use App\Models\User as UserModel;
use App\Models\systemSettings\Role as roleModel;
use App\Models\systemSettings\RoleUser as roleUserModel;
use App\Repositories\systemSettings\role_user\RoleUserRepository;
use App\Models\systemSettings\RoleUser;
use ConfigHelper;
// use DB;
use Illuminate\Support\Facades\DB;
use DataTables;
use Yajra\DataTables\Html\Builder;
use Yajra\DataTables\CollectionDataTable;
use Illuminate\Support\Facades\Auth;


class EloquentProfStaffRepository implements ProfStaffRepository {

	public function find($id)
	{
		return ProfStaff::find($id);
	}

	public function findUser($id)
	{
		return User::where('person_id', $id);
	}

	public function all()
	{
		return ProfStaff::all();
	}

	public function create($input)
	{
		$profStaff = new ProfStaff;
		$profStaff->employee_id = @$input['person_id'];
		$profStaff->position_type_id = @$input['position_type_id'];
        $profStaff->prof_company_id = @$input['prof_company_id'];
        $profStaff->created_by = Auth::user()->id;

		$profStaff->save();
		return $profStaff;
	}

	public function update($id, $input)
	{
		$profStaff = ProfStaff::find($id);
		$profStaff->position_type_id = @$input['position_type_id'];
		$profStaff->save();
		$user = UserModel::where('person_id', $profStaff->employee_id)->first();

		if ($user) {
			$user->role = @$input['roles_id'];
			$user->save();
			$roleUser = RoleUserModel::where('user_id', $user->id)->first();
			if ($roleUser) {
				$roleUser->role_id = @$input['roles_id'];
				$roleUser->save();
			}
		}

		return $profStaff;
	}


	public function getDatatableList($searchData)
    {
		$profStaff = ProfStaff::select('*')->where('prof_company_id', $searchData->get('profCompany'));
     
		$qry = $profStaff;
		$data = Datatables::make($qry)

		->filter(function ($qry) use ($searchData) {
			if(@$searchData->has('prof_staff_position') && $searchData->get('prof_staff_position') != null)
			{
				$qry->where('position_type_id',  $searchData->get('prof_staff_position'));
			}
		})
		->addColumn('first_name', function($profStaff){
			return @$profStaff->person->first_name;
		})
		->addColumn('name', function($profStaff){
			return @$profStaff->person->name;
		})
		->addColumn('person_register', function($profStaff){
			return @$profStaff->person->person_register;
		})
		->addColumn('mobile_phone', function($profStaff){
			return @$profStaff->user->phone;
		})
		->addColumn('position', function($profStaff){
			return @$profStaff->position->name;
		})
        ->addColumn('action', function ($profStaff) {
			$actionHtml = "";
          
			$actionHtml .= '<a href="#" onclick="editProfStaff('.$profStaff->id.','.$profStaff->employee_id.')" class="btn btn-icon btn-sm me-1">
									<svg class="w-4 h-4 text-green-600" aria-hprof_organisation_idden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 20 20">
										<path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 17v1a.97.97 0 0 1-.933 1H1.933A.97.97 0 0 1 1 18V5.828a2 2 0 0 1 .586-1.414l2.828-2.828A2 2 0 0 1 5.828 1h8.239A.97.97 0 0 1 15 2M6 1v4a1 1 0 0 1-1 1H1m13.14.772 2.745 2.746M18.1 5.612a2.086 2.086 0 0 1 0 2.953l-6.65 6.646-3.693.739.739-3.692 6.646-6.646a2.087 2.087 0 0 1 2.958 0Z"/>
									</svg>
							</a>';
			$actionHtml .= '<a href="#" onclick="deleteProfStaff('.$profStaff->id.','.$profStaff->employee_id.')" class="btn btn-icon btn-sm">
								<svg class="w-4 h-4 text-red-600" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 18 20">
									<path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M1 5h16M7 8v8m4-8v8M7 1h4a1 1 0 0 1 1 1v3H6V2a1 1 0 0 1 1-1ZM3 5h12v13a1 1 0 0 1-1 1H4a1 1 0 0 1-1-1V5Z"/>
								</svg>
							</a>';
			return $actionHtml;
        })->rawColumns(['action','position','mobile_phone','person_register','name','first_name',])
        ->make(true);
        return $data;
    }

	public function delete($id)
	{
		$profStaff = ProfStaff::find($id);
		if ($profStaff) {
			$profStaff->roleUserModel()->delete();
			$profStaff->roleUserModel()->delete();
			$profStaff->delete();
			return response()->json(['success' => true, 'message' => 'Record deleted successfully']);
		} else {
			return response()->json(['success' => false, 'message' => 'Record not found'], 404);
		}
	}
	public function addHeatValue($id, $year, $month, $ProfStaffData)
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
		$heatData->heat_value = @$ProfStaffData->q;
		$heatData->save();

		return $heatData;
	}

	public function getJsonDataById($id)
	{
		$ProfStaff = @DB::select("select bu.*, public.st_asgeojson(geometry) as geom, cl.fill_color, cl.boundary_color from ghg_main.ghg_object_geom bu join ProfStaff.cl_ProfStaff cl on bu.object_purpose_type = cl.id where bu.id = $id")[0];

		return $ProfStaff;
	}
	public function profStaff1($prof_company_id, $position_type_id)
    {
		$profStaff = ProfStaff::where('prof_company_id', $prof_company_id)->where('position_type_id', $position_type_id)->first();

        return $profStaff;
    }
	public function profStaff2($prof_company_id)
    {
		$profStaff = ProfStaff::where('prof_company_id', $prof_company_id)->first();
		// dd($profStaff, $prof_company_id);

        return $profStaff;
    }
	// public function staff_info()
    // {
	// 	$staff_info =  LegalEntities::where('person_id', $profStaff->employee_id)->select('*')->first();

    //     return $staff_info;
    // }
	// public function user()
    // {
	// 	$user = UserModel::where('person_id', $profStaff->employee_id)->select('*')->first();

    //     return $user;
    // }
	// public function checkUsername()
    // {
	// 	$checkUsername = UserModel::where('username', $input['username'])->get();

    //     return $checkUsername;
    // }
	public function profStaffs()
    {
		$profStaffs = ProfStaff::where('object_type', 602)->whereDoesntHave('heatingData', function($heatData) use($year, $month){
			$heatData->where('value_year', $year)->where('value_month', $month)->whereNotNull('heat_value');
		})->get();

        return $profStaffs;
    }
	public function staff_infos()
    {
		$staff_info =  LegalEntities::where('person_id', $person_id)->select('*')->first();

        return $staff_info;
    }
	public function roles()
    {
		$roles = roleModel::select('role_id', 'name')->get();

        return $roles;
    }
	public function staff_user_count()
    {
		$staff_user_count = \DB::select("select count(*) as count from system_main.sm_user su 
		where su.person_id = $person_id");

        return $staff_user_count;
    }
	// public function staff_user_info()
    // {
	// 	$staff_user_info = UserModel::where('person_id', $person_id)->select('*')->first();

    //     return $staff_user_info;
    // }
	// public function staff_user_count1()
    // {
	// 	$staff_user_count = \DB::select("select count(*) as count from system_main.sm_user su 
	// 	where su.person_id = $employee_id");

    //     return $staff_user_count;
    // }
}

