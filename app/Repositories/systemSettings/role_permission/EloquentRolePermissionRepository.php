<?php

namespace App\Repositories\systemSettings\role_permission;

use App\Repositories\systemSettings\role_permission\RolePermissionRepository;
use App\Models\systemSettings\RolePermission;
use App\Models\systemSettings\Permission;
use DataTables;
use Illuminate\Support\Facades\DB;

class EloquentRolePermissionRepository implements RolePermissionRepository
{
	public function find($id)
	{
		return RolePermission::find($id);
	}
	public function findRole($role_id, $menu_id)
	{
		$data = DB::select("SELECT sp.permission_id, sp.name_mn,
		CASE 
			WHEN srp.permission_id IS NOT NULL THEN true
			ELSE false
		END AS is_checked
	FROM system_main.sm_permission sp
	LEFT JOIN system_main.sm_role_permission srp ON srp.menu_id = $menu_id AND srp.role_id = $role_id AND srp.permission_id = sp.permission_id;
	");
		return $data;
	}

	public function all()
	{
		return RolePermission::all();
	}
	public function create($input)
	{
		$role_permission = new RolePermission();
		$role_permission->role_id = @$input['role_id'];
		$role_permission->permission_id = @$input['permission_id'];
		$role_permission->save();
		return $role_permission;
	}

	public function update($id, $input)
	{
		$role_permission = RolePermission::find($id);
		$role_permission->role_id = @$input['role_id'];
		$role_permission->permission_id = @$input['permission_id'];
		$role_permission->save();
		return $role_permission;
	}

	public function delete($id)
	{
		$role_permission = RolePermission::find($id);
		return $role_permission->delete();
	}
	public function getDatatableList($searchData)
	{
		$searchValue = $searchData->get('role_permission_search');
		$query = RolePermission::query();
		if (!empty($searchValue)) {
			$query->where(function ($subQuery) use ($searchValue) {
				$subQuery->where('role_id', 'like', '%' . $searchValue . '%')
					->orWhere('permission_id', 'like', '%' . $searchValue . '%');
			});
		}
		$data = DataTables::of($query)
			->editColumn('created_at', function ($role_permission) {
				return @$role_permission->created_at;
			})
			->editColumn('role_id', function ($role_permission) {
				return optional($role_permission->getRole)->name;
			})
			->editColumn('permission_id', function ($role_permission) {
				return @$role_permission->getPermission->name_mn;
			})
			->addColumn('action', function ($role_permission) {
				$actionHtml = "";
				$actionHtml .= '<a href="" onclick="editRolePermission(' . $role_permission->permission_id . ')" class="btn btn-icon btn-sm">
								<svg class="w-4 h-4 text-green-600" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 20 20">
									<path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 17v1a.97.97 0 0 1-.933 1H1.933A.97.97 0 0 1 1 18V5.828a2 2 0 0 1 .586-1.414l2.828-2.828A2 2 0 0 1 5.828 1h8.239A.97.97 0 0 1 15 2M6 1v4a1 1 0 0 1-1 1H1m13.14.772 2.745 2.746M18.1 5.612a2.086 2.086 0 0 1 0 2.953l-6.65 6.646-3.693.739.739-3.692 6.646-6.646a2.087 2.087 0 0 1 2.958 0Z"/>
								</svg>
							</a>';
				$actionHtml .= '<a href="#" onclick="deleteRolePermission(' . $role_permission->permission_id . ')" class="btn btn-icon btn-sm">
								<svg class="w-4 h-4 text-red-600" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 18 20">
									<path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M1 5h16M7 8v8m4-8v8M7 1h4a1 1 0 0 1 1 1v3H6V2a1 1 0 0 1 1-1ZM3 5h12v13a1 1 0 0 1-1 1H4a1 1 0 0 1-1-1V5Z"/>
								</svg>
							</a>';
				return $actionHtml;
			})->rawColumns(['action',])
			->make(true);
		return $data;
	}
}
