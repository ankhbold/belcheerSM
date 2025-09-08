<?php
namespace App\Repositories\rancherHousehold\householdMember;

use App\Models\rancherHousehold\HouseholdMember;
use App\Repositories\rancherHousehold\householdMember\HouseholdMemberRepository;
use DataTables;
use DB;
use Illuminate\Support\Facades\Auth;

class EloquentHouseholdMemberRepository implements HouseholdMemberRepository
{
    public function find($id)
	{
		return HouseholdMember::find($id);
	}

	public function all()
	{
		return HouseholdMember::all();
	}

	public function create($input)
	{
		$HouseholdMember = new HouseholdMember();
		$HouseholdMember->member_person_id = @$input['member_person_id'];
		$HouseholdMember->person_group_id = @$input['member_group_id'];
		$HouseholdMember->member_type = @$input['add_member_role'];
		$HouseholdMember->created_by = Auth::user()->id;
		$HouseholdMember->save();

		return $HouseholdMember;
    }

    public function delete($id)
	{
		$HouseholdMember = HouseholdMember::find($id);
		return $HouseholdMember->delete();
    }

	public function getDatatableList($searchData)
	{
		$rancher_housHousehold = DB::select("select bs.person_register,bs.first_name as legal_name, cc.name as g_type, bsg.*
		from base.bs_person_group bsg
		left join base.bs_person bs on bsg.boss_person_id = bs.person_id
		left join codelists.cl_codelists cc on bsg.group_type = cc.id
		");

    	$searchValue = $searchData->get('permission_search');

		$query = HouseholdMember::query();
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

			$actionHtml .= '<a href="#" onclick="editHouseholdMember(' . $rancher_housHousehold->id . ')" class="btn btn-icon btn-sm">
								<svg class="w-4 h-4 text-green-600" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 20 20">
									<path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 17v1a.97.97 0 0 1-.933 1H1.933A.97.97 0 0 1 1 18V5.828a2 2 0 0 1 .586-1.414l2.828-2.828A2 2 0 0 1 5.828 1h8.239A.97.97 0 0 1 15 2M6 1v4a1 1 0 0 1-1 1H1m13.14.772 2.745 2.746M18.1 5.612a2.086 2.086 0 0 1 0 2.953l-6.65 6.646-3.693.739.739-3.692 6.646-6.646a2.087 2.087 0 0 1 2.958 0Z"/>
								</svg>
							</a>';
			$actionHtml .= '<a href="#"  onclick="deleteHouseholdMember(' . $rancher_housHousehold->id . ')" class="btn btn-icon btn-sm">
								<svg class="w-4 h-4 text-red-600" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 18 20">
									<path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M1 5h16M7 8v8m4-8v8M7 1h4a1 1 0 0 1 1 1v3H6V2a1 1 0 0 1 1-1ZM3 5h12v13a1 1 0 0 1-1 1H4a1 1 0 0 1-1-1V5Z"/>
								</svg>
							</a>';
			return $actionHtml;
		})->rawColumns(['action',])
		->make(true);

		return $data;
	}

	public function getFirstHouseholdMemberByMemberPersonId($id){
		return HouseholdMember::where('member_person_id', $id)->first();
	}

	public function getHouseholdMemberByPersonGroupId($id)
	{
		return HouseholdMember::where('person_group_id', $id)->get();
	}
}