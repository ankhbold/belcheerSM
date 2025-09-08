<?php

namespace App\Repositories\rancherHousehold;
//models
use App\Models\baseLayers\BaseLayers;
use App\Models\rancherHousehold\HouseholdMember;
use App\Models\rancherHousehold\HouseholdLocation;
use App\Models\rancherHousehold\Livestock;
use App\Models\rancherHousehold\RancherHousehold;

use App\Repositories\rancherHousehold\RancherHouseholdRepository;

use DataTables;
use DB;
use Request;
use Illuminate\Support\Facades\Auth;

class EloquentRancherHouseholdRepository implements RancherHouseholdRepository
{
	public function find($id)
	{
		return RancherHousehold::find($id);
	}

	public function all()
	{
		return RancherHousehold::all();
	}

	public function create($input)
	{
		$rancherHousehold = new RancherHousehold();
		$rancherHousehold->boss_person_id = @$input['rancher_person_id'];
		$rancherHousehold->group_name = @$input['rancher_name'];
		$rancherHousehold->group_type = 43;
		$rancherHousehold->created_by = Auth::user()->id;
		$rancherHousehold->save();

		$householdMember = new HouseholdMember();
		$householdMember->member_person_id = @$input['rancher_person_id'];
		$householdMember->person_group_id = null;
		$householdMember->member_type = @$input['member_role'];
		$householdMember->created_by = Auth::user()->id;
		$householdMember->save();
		return $rancherHousehold;
	}

	public function createMember($input)
	{
		$rancherHousehold = new HouseholdMember();
		$rancherHousehold->member_person_id = @$input['rancher_person_id'];
		$rancherHousehold->person_group_id = $rancherHousehold->id;
		$householdMember->member_type = @$input['member_role'];
		$householdMember->created_by = Auth::user()->id;
		$rancherHousehold->save();

		return $rancherHousehold;
	}

	public function delete($id)
	{
		$rancherHousehold = RancherHousehold::find($id);
		$members = HouseholdMember::where('person_group_id', $id)->get();
		foreach ($members as $member) {
			$member->delete();
		}

		$livestocks = Livestock::where('person_group_id', $id)->get();
		foreach ($livestocks as $livestock) {
			$livestock->delete();
		}

		return $rancherHousehold->delete();
	}

	public function getDatatableList($searchData)
	{
		$user = auth()->user();
		$userId = $user->id;
		$roleId = $user->role;

		$search_name = mb_strtolower($searchData->get('search_rancher_name'));
		$search_register = mb_strtolower($searchData->get('search_rancher_register'));
		$whereConditions = [];

		if (!empty($search_name)) {
			$whereConditions[] = "LOWER(bsg.group_name) like '%" . $search_name . "%'";
		}

		if (!empty($search_register)) {
			$whereConditions[] = "LOWER(bs.person_register) like '%" . $search_register . "%'";
		}
		
		if ($roleId != 1) {
			$whereConditions[] = "bsg.created_by = {$userId}";
		}

		$whereSql = $whereConditions ? 'WHERE ' . implode(' AND ', $whereConditions) : '';
		$rancher_housHousehold = DB::select("
			SELECT bs.name, bs.person_register, bs.first_name AS legal_name, cc.name AS g_type, bsg.*
			FROM base.bs_person_group bsg
			LEFT JOIN base.bs_person bs ON bsg.boss_person_id = bs.person_id
			LEFT JOIN codelists.cl_codelists cc ON bsg.group_type = cc.id
			$whereSql
		");

		$data = DataTables::make($rancher_housHousehold)
			->editColumn('created_at', function ($rancher_housHousehold) {
				return @$rancher_housHousehold->created_at;
			})
			->addColumn('action', function ($rancher_housHousehold) {
				$actionHtml = "";
				$actionHtml .= '<a href="#" onclick="editRancherHousehold(' . $rancher_housHousehold->id . ')" class="btn btn-icon btn-sm">
								<svg class="w-4 h-4 text-green-600" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 20 20">
									<path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 17v1a.97.97 0 0 1-.933 1H1.933A.97.97 0 0 1 1 18V5.828a2 2 0 0 1 .586-1.414l2.828-2.828A2 2 0 0 1 5.828 1h8.239A.97.97 0 0 1 15 2M6 1v4a1 1 0 0 1-1 1H1m13.14.772 2.745 2.746M18.1 5.612a2.086 2.086 0 0 1 0 2.953l-6.65 6.646-3.693.739.739-3.692 6.646-6.646a2.087 2.087 0 0 1 2.958 0Z"/>
								</svg>
							</a>';
				$actionHtml .= '<a href="#"  onclick="deleteRancherHousehold(' . $rancher_housHousehold->id . ')" class="btn btn-icon btn-sm">
								<svg class="w-4 h-4 text-red-600" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 18 20">
									<path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M1 5h16M7 8v8m4-8v8M7 1h4a1 1 0 0 1 1 1v3H6V2a1 1 0 0 1 1-1ZM3 5h12v13a1 1 0 0 1-1 1H4a1 1 0 0 1-1-1V5Z"/>
								</svg>
							</a>';
				return $actionHtml;
			})->rawColumns(['action',])
			->make(true);

		return $data;
	}

	public function getSeasonDatatableList($id)
	{
		$seasons = HouseholdLocation::where('person_group_id', $id)->orderBy('current_year');

		$query = HouseholdLocation::leftJoin('codelists.cl_codelists', 'pasture.ps_person_group_location.pasture_type', '=', 'codelists.cl_codelists.id')
			->where('pasture.ps_person_group_location.person_group_id', '=', $id)
			->select('pasture.ps_person_group_location.*', 'codelists.cl_codelists.name as season');

		$data = DataTables::make($query)
			->editColumn('created_at', function ($item) {
				return @$item->created_at;
			})
			->addColumn('action_show', function ($item) {
				$actionHtml = "";
				if ($item->layer_geom_id !== null) {
					$baseLayer = BaseLayers::selectRaw('ST_AsText(geometry) as geometry')->find($item->layer_geom_id);

					$actionHtml .= '<a href="#" id="rancherLocation" onclick="zoomToGeomID(\'' . $item->layer_geom_id . '\')" class="tooltip btn btn-icon btn-sm">
										<svg class="w-4 h-4 text-gray-900" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 20 14">
											<g stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.1">
												<path d="M10 10a3 3 0 1 0 0-6 3 3 0 0 0 0 6Z" />
												<path d="M10 13c4.97 0 9-2.686 9-6s-4.03-6-9-6-9 2.686-9 6 4.03 6 9 6Z" />
											</g>
										</svg>
										<div class="location_top">
											<h3>Байршил харах</h3>
											<i></i>
                                    	</div>
									</a>';
					// $actionHtml .= '<a href="#" onclick="print(\'' . $item->layer_geom_id . '\')" class="tooltip btn btn-icon btn-sm">
					// 					<svg class="w-5 h-5 text-lime-600" xmlns="http://www.w3.org/2000/svg" version="1.1" xmlns:xlink="http://www.w3.org/1999/xlink" width="512" height="512" x="0" y="0" viewBox="0 0 682.667 682.667" style="enable-background:new 0 0 512 512" xml:space="preserve" class=""><g><defs>
					// 						<clipPath id="a" clipPathUnits="userSpaceOnUse"><path d="M0 512h512V0H0Z" fill="currentColor" opacity="1" data-original="#000000"></path></clipPath></defs><g clip-path="url(#a)" transform="matrix(1.33333 0 0 -1.33333 0 682.667)"><path d="M0 0h29c33.14 0 60 26.86 60 60v120c0 33.14-26.86 60-60 60h-362c-33.14 0-60-26.86-60-60V60c0-33.14 26.86-60 60-60h29" style="stroke-width:30;stroke-linecap:round;stroke-linejoin:round;stroke-miterlimit:10;stroke-dasharray:none;stroke-opacity:1" transform="translate(408 128)" fill="none" stroke="currentColor" stroke-width="30" stroke-linecap="round" stroke-linejoin="round" stroke-miterlimit="10" stroke-dasharray="none" stroke-opacity="" data-original="#000000" class=""></path><path d="M0 0h-352" style="stroke-width:30;stroke-linecap:round;stroke-linejoin:round;stroke-miterlimit:10;stroke-dasharray:none;stroke-opacity:1" transform="translate(432 208)" fill="none" stroke="currentColor" stroke-width="30" stroke-linecap="round" stroke-linejoin="round" stroke-miterlimit="10" stroke-dasharray="none" stroke-opacity="" data-original="#000000" class=""></path><path d="M0 0h244c16.568 0 30 13.432 30 30v163H-30V30C-30 13.432-16.568 0 0 0Z" style="stroke-width:30;stroke-linecap:round;stroke-linejoin:round;stroke-miterlimit:10;stroke-dasharray:none;stroke-opacity:1" transform="translate(134 15)" fill="none" stroke="currentColor" stroke-width="30" stroke-linecap="round" stroke-linejoin="round" stroke-miterlimit="10" stroke-dasharray="none" stroke-opacity="" data-original="#000000" class=""></path><path d="M0 0h-80" style="stroke-width:30;stroke-linecap:round;stroke-linejoin:round;stroke-miterlimit:10;stroke-dasharray:none;stroke-opacity:1" transform="translate(296 144)" fill="none" stroke="currentColor" stroke-width="30" stroke-linecap="round" stroke-linejoin="round" stroke-miterlimit="10" stroke-dasharray="none" stroke-opacity="" data-original="#000000" class=""></path><path d="M0 0h-80" style="stroke-width:30;stroke-linecap:round;stroke-linejoin:round;stroke-miterlimit:10;stroke-dasharray:none;stroke-opacity:1" transform="translate(296 80)" fill="none" stroke="currentColor" stroke-width="30" stroke-linecap="round" stroke-linejoin="round" stroke-miterlimit="10" stroke-dasharray="none" stroke-opacity="" data-original="#000000" class=""></path><path d="M0 0h-48" style="stroke-width:30;stroke-linecap:round;stroke-linejoin:round;stroke-miterlimit:10;stroke-dasharray:none;stroke-opacity:1" transform="translate(128 304)" fill="none" stroke="currentColor" stroke-width="30" stroke-linecap="round" stroke-linejoin="round" stroke-miterlimit="10" stroke-dasharray="none" stroke-opacity="" data-original="#000000" class=""></path><path d="M0 0h184c33.137 0 60-26.863 60-60v-69H-60v69C-60-26.863-33.137 0 0 0z" style="stroke-width:30;stroke-linecap:round;stroke-linejoin:round;stroke-miterlimit:10;stroke-dasharray:none;stroke-opacity:1" transform="translate(164 497)" fill="none" stroke="currentColor" stroke-width="30" stroke-linecap="round" stroke-linejoin="round" stroke-miterlimit="10" stroke-dasharray="none" stroke-opacity="" data-original="#000000" class=""></path></g></g>
					// 					</svg>
					// 					<div class="location_top">
					// 						<h3>Хэвлэх</h3>
					// 						<i></i>
                    //                 	</div>
					// 				</a>';
				} else {
					$actionHtml .= '<a href="#" id="rancherLocation" onclick="addLocation(' . $item->id . ')" class="tooltip btn btn-icon btn-sm">
										<svg class="w-4 h-4 text-gray-900" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 20 20">
											<path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.1" d="M10 5.757v8.486M5.757 10h8.486M19 10a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
										</svg>
										<div class="location_top">
											<h3>Байршил нэмэх</h3>
											<i></i>
                                    	</div>
									</a>	
									';
				}
				return $actionHtml;
			})
			->addColumn('action_delete', function ($item) {
				$actionHtml = "";
				$actionHtml .= '<a href="#"  onclick="deleteSeason(' . $item->id . ')" class="btn btn-icon btn-sm">
								<svg class="w-4 h-4 text-red-600" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 18 20">
									<path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M1 5h16M7 8v8m4-8v8M7 1h4a1 1 0 0 1 1 1v3H6V2a1 1 0 0 1 1-1ZM3 5h12v13a1 1 0 0 1-1 1H4a1 1 0 0 1-1-1V5Z"/>
								</svg>
							</a>';
				return $actionHtml;
			})
			->rawColumns(['action_show', 'action_delete'])

			->make(true);

		return $data;
	}

	public function getLivestockDatatableList($searchData)
	{
		$query = Livestock::leftJoin('codelists.cl_codelists', 'pasture.ps_person_group_livestock.live_stock_type', '=', 'codelists.cl_codelists.id')
			->where('pasture.ps_person_group_livestock.person_group_id', '=', $searchData->get('livestock_member_id'))
			->where('pasture.ps_person_group_livestock.current_year', '=', $searchData->get('livestock_year'))
			->select('pasture.ps_person_group_livestock.*', 'codelists.cl_codelists.name as livestock', 'codelists.cl_codelists.order_no as order_no');

		$data = DataTables::make($query)
			->editColumn('created_at', function ($item) {
				return @$item->created_at;
			})
			->rawColumns(['action_delete'])
			->make(true);

		return $data;
	}

	public function getFirstDataByBossPersonId($id)
	{
		return RancherHousehold::where('boss_person_id', $id)->first();
	}

	public function getRancherHouseholdBossByRegisterAndSeason($register, $pasture_type)
	{
		$result = DB::select("select bp.person_id, bp.person_register, bp.first_name, bp.name, ppgl.pasture_type, cc.name as pasture_type_name, ppgl.current_year, ppgl.layer_geom_id, bpg.group_name 
		from base.bs_person_group bpg 
		left join base.bs_person bp on bpg.boss_person_id = bp.person_id 
		left join pasture.ps_person_group_location ppgl on bpg.id = ppgl.person_group_id 
		left join codelists.cl_codelists cc on ppgl.pasture_type = cc.id 
        where bp.person_register like '%' || ? || '%' and ppgl.pasture_type = ?", [$register, $pasture_type]);
		return $result;
	}
}
