<?php

namespace App\Repositories\systemSettings\role_layer_type;

use App\Models\systemSettings\RoleLayerType;
use App\Repositories\systemSettings\role_layer_type\RoleLayerTypeRepository;
use App\Models\systemSettings\RolePermission;
use DataTables;
use DB;

class EloquentRoleLayerTypeRepository implements RoleLayerTypeRepository
{
	public function find($id)
	{
		return RoleLayerType::find($id);
	}
	public function all()
	{
		return RoleLayerType::all();
	}
	public function create($input)
	{
		$role_layer_type = new RoleLayerType();
		$role_layer_type->role_id = @$input['role_id'];
		$role_layer_type->role_layer_type_id = @$input['role_layer_type_id'];
		$role_layer_type->save();

		return $role_layer_type;
	}

	public function update($id, $input)
	{
		$role_layer_type = RoleLayerType::find($id);
		$role_layer_type->role_id = @$input['role_id'];
		$role_layer_type->role_layer_type_id = @$input['role_layer_type_id'];
		$role_layer_type->save();

		return $role_layer_type;
	}

	public function delete($id)
	{
		$role_layer_type = RoleLayerType::find($id);
		return $role_layer_type->delete();
	}

	public function getDatatableList($searchData, $id)
	{
		$searchValue = $searchData->get('role_layer_type_search');
		$query = RoleLayerType::query();
		$layer_type_ids = DB::select("select srl.layer_type_id
		from system_main.sm_role_layer srl 
		where role_id = $id");
		if (!empty($searchValue)) {
			$query->where(function ($subQuery) use ($searchValue) {
				$subQuery->where('role_id', 'like', '%' . $searchValue . '%')
					->orWhere('role_layer_type_id', 'like', '%' . $searchValue . '%');
			});
		}
		$data = DataTables::of($query)
			->editColumn('created_at', function ($role_layer_type) {
				return @$role_layer_type->created_at;
			})
			->editColumn('role_id', function ($role_layer_type) {
				return optional($role_layer_type->getRole)->name;
			})
			->editColumn('layer_type_id', function ($role_layer_type) {
				return @$role_layer_type->getLayerType->name;
			})
			->addColumn('action', function ($role_layer_type) use ($layer_type_ids) {
				$match = false;
				foreach ($layer_type_ids as $layer_type_id) {
					if ($layer_type_id->layer_type_id == $role_layer_type->layer_type_id) {
						$match = true;
						break;
					}
				}
				$actionHtml = "";
				if ($match) {
					$actionHtml .= '<a href="" onclick="saveRoleLayerType(' . $role_layer_type->role_layer_type_id . ')" class="btn btn-icon btn-sm">
								<input id="role-layer-checkbox" type="checkbox" value="" checked class="w-4 h-4 text-lime-600 bg-gray-100 border-gray-300 rounded focus:ring-lime-500 focus:ring-2">
							</a>';
					$actionHtml .= "";
					return $actionHtml;
				} else {
					$actionHtml .= '<a href="" onclick="editRoleLayerType(' . $role_layer_type->role_layer_type_id . ')" class="btn btn-icon btn-sm">
								<input id="role-layer-checkbox" type="checkbox" value="" class="w-4 h-4 text-lime-600 bg-gray-100 border-gray-300 rounded focus:ring-lime-500 focus:ring-2">
							</a>';
					$actionHtml .= "";
					return $actionHtml;
				}
				$actionHtml = "";
				return $actionHtml;
			})->rawColumns(['action',])
			->make(true);
		return $data;
	}
}
