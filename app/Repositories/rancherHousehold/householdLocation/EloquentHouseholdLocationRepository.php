<?php
namespace App\Repositories\rancherHousehold\householdLocation;

use App\Models\rancherHousehold\HouseholdLocation;
use App\Models\baseLayers\BaseLayers;

use App\Repositories\rancherHousehold\householdLocation\HouseholdLocationRepository;
use DataTables;
use DB;
use Config;
use Illuminate\Support\Facades\Auth;

class EloquentHouseholdLocationRepository implements HouseholdLocationRepository
{
    public function find($id)
	{
		return HouseholdLocation::find($id);
	}

	public function all()
	{
		return HouseholdLocation::all();
	}

	public function create($input)
	{
		$HouseholdLocation = new HouseholdLocation();
		$HouseholdLocation->person_group_id = @$input['member_group_id'];
		$HouseholdLocation->layer_type_id =  Config::get('codelists.layer_type')['rancher_household_layer_type'];
		$HouseholdLocation->current_year = @$input['location-year'];
		$HouseholdLocation->pasture_type = @$input['location-season'];
		$HouseholdLocation->created_by = Auth::user()->id;
		$HouseholdLocation->save();

		return $HouseholdLocation;
    }

	public function addLocationPoint($input)
	{
		$HouseholdLocation = HouseholdLocation::find($input['id']);

		$HouseholdLocation->layer_geom_id = @$input['layer_geom_id'];
		$HouseholdLocation->save();

		return $HouseholdLocation;
    }

    public function delete($id)
	{
		$HouseholdLocation = HouseholdLocation::find($id);
		$baseLayer = BaseLayers::find($HouseholdLocation->layer_geom_id);
		if($baseLayer){
			$baseLayer->delete();
		}

		return $HouseholdLocation->delete();
    }

	public function getDatatableList($searchData)
	{
		$rancher_housHousehold = DB::select("select bs.person_register,bs.first_name as legal_name, cc.name as g_type, bsg.*
		from base.bs_person_group bsg
		left join base.bs_person bs on bsg.boss_person_id = bs.person_id
		left join codelists.cl_codelists cc on bsg.group_type = cc.id
		");

    	$searchValue = $searchData->get('permission_search');

		$query = HouseholdLocation::query();
		if (!empty($searchValue)) {
			$query->where(function ($subQuery) use ($searchValue) {
				$subQuery->where('code', 'like', '%' . $searchValue . '%')
					->orWhere('name', 'like', '%' . $searchValue . '%')
					->orWhere('name_mn', 'like', '%' . $searchValue . '%');
			});
		}

		$data = DataTables::make($rancher_housHousehold)
		->editColumn('created_at', function ($rancher_housHousehold) {
			return @$rancher_housHousehold->created_at;
		})
		->addColumn('action', function ($rancher_housHousehold) {
			$actionHtml = "";

			$actionHtml = "";

			$actionHtml .= '<a href="#" onclick="editHouseholdLocation(' . $rancher_housHousehold->id . ')" class="btn btn-icon btn-sm">
								<svg class="w-4 h-4 text-green-600" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 20 20">
									<path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 17v1a.97.97 0 0 1-.933 1H1.933A.97.97 0 0 1 1 18V5.828a2 2 0 0 1 .586-1.414l2.828-2.828A2 2 0 0 1 5.828 1h8.239A.97.97 0 0 1 15 2M6 1v4a1 1 0 0 1-1 1H1m13.14.772 2.745 2.746M18.1 5.612a2.086 2.086 0 0 1 0 2.953l-6.65 6.646-3.693.739.739-3.692 6.646-6.646a2.087 2.087 0 0 1 2.958 0Z"/>
								</svg>
							</a>';
			$actionHtml .= '<a href="#"  onclick="deleteHouseholdLocation(' . $rancher_housHousehold->id . ')" class="btn btn-icon btn-sm">
								<svg class="w-4 h-4 text-red-600" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 18 20">
									<path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M1 5h16M7 8v8m4-8v8M7 1h4a1 1 0 0 1 1 1v3H6V2a1 1 0 0 1 1-1ZM3 5h12v13a1 1 0 0 1-1 1H4a1 1 0 0 1-1-1V5Z"/>
								</svg>
							</a>';
			return $actionHtml;
		})->rawColumns(['action',])
		->make(true);

		return $data;
	}

	public function getLocationByPersonGroupId($id)
	{
		return HouseholdLocation::where('person_group_id', $id)->get();
	}
}