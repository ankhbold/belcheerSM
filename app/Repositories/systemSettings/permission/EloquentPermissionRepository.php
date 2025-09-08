<?php

namespace App\Repositories\systemSettings\permission;

use App\Repositories\systemSettings\permission\PermissionRepository;
use App\Models\Permission;
use DataTables;

class EloquentPermissionRepository implements PermissionRepository
{
	public function find($id)
	{
		return Permission::find($id);
	}
	public function all()
	{
		return Permission::all();
	}
	public function create($input)
	{
		$permission = new Permission();
		$permission->code = @$input['code'];
		$permission->name = @$input['name'];
		$permission->name_mn = @$input['name_mn'];
		$permission->save();

		return $permission;
	}

	public function update($id, $input)
	{
		$permission = Permission::find($id);
		$permission->code = @$input['code'];
		$permission->name = @$input['name'];
		$permission->name_mn = @$input['name_mn'];
		$permission->save();

		return $permission;
	}

	public function delete($id)
	{
		$permission = Permission::find($id);
		return $permission->delete();
	}
	public function getDatatableList($searchData)
	{
		$searchValue = $searchData->get('permission_search');
		$query = Permission::query();
		if (!empty($searchValue)) {
			$query->where(function ($subQuery) use ($searchValue) {
				$subQuery->where('code', 'like', '%' . $searchValue . '%')
					->orWhere('name', 'like', '%' . $searchValue . '%')
					->orWhere('name_mn', 'like', '%' . $searchValue . '%');
			});
		}
		$data = DataTables::of($query)
			->editColumn('created_at', function ($permission) {
				return @$permission->created_at;
			})
			->addColumn('action', function ($permission) {
				$actionHtml = "";

				$actionHtml = "";

				$actionHtml .= '<a href="#" onclick="editPermission(' . $permission->permission_id . ')" class="btn btn-icon btn-sm">
								<svg class="w-4 h-4 text-green-600" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 20 20">
									<path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 17v1a.97.97 0 0 1-.933 1H1.933A.97.97 0 0 1 1 18V5.828a2 2 0 0 1 .586-1.414l2.828-2.828A2 2 0 0 1 5.828 1h8.239A.97.97 0 0 1 15 2M6 1v4a1 1 0 0 1-1 1H1m13.14.772 2.745 2.746M18.1 5.612a2.086 2.086 0 0 1 0 2.953l-6.65 6.646-3.693.739.739-3.692 6.646-6.646a2.087 2.087 0 0 1 2.958 0Z"/>
								</svg>
							</a>';
				$actionHtml .= '<a href="#" onclick="deletePermission(' . $permission->permission_id . ')" class="btn btn-icon btn-sm">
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
