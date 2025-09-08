<?php

namespace App\Repositories\systemSettings\role_menu;

use App\Repositories\systemSettings\role_menu\RoleMenuRepository;
use App\Models\systemSettings\RoleMenu;
use DataTables;
use DB;
use Illuminate\Support\Facades\Auth;

class EloquentRoleMenuRepository implements RoleMenuRepository
{
	public function find($id)
	{
		return RoleMenu::find($id);
	}
	public function all()
	{
		return RoleMenu::all();
	}

	public function create($input)
	{
		$role_menu = new RoleMenu();
		$role_menu->role_id = @$input['role_id'];
		$role_menu->menu_id = @$input['menu_id'];
		$role_menu->created_by = Auth::user()->id;
		$role_menu->save();

		return $role_menu;
	}
	public function update($id, $input)
	{
		$role_menu = RoleMenu::find($id);
		$role_menu->role_id = @$input['role_id'];
		$role_menu->menu_id = @$input['menu_id'];
		$role_menu->updated_by = Auth::user()->id;
		if (array_key_exists('is_active', $input)) {
			$role_menu->is_active = TRUE;
		} else {
			$role_menu->is_active = FALSE;
		}
		$role_menu->save();
		return $role_menu;
	}
	// public function delete($id)
	// {
	// 	$role_menu = RoleMenu::find($id);
	// 	return $role_menu->delete();
	// }
	public function delete($id)
	{
		$role_menu = RoleMenu::find($id);
		$role_menu->delete();

		return response()->json(['message' => 'Attribute deleted successfully.']);
	}
	public function getDatatableList($searchData)
	{
		$searchValue = $searchData->get('role_search');
		$id = 2;

		$query = DB::select('SELECT srm.menu_id, sr.role_id, sr.name AS role_name, sm.name AS menu_name
		FROM system_main.sm_role_menu srm 
		LEFT JOIN system_main.sm_role sr ON srm.role_id = sr.role_id
		LEFT JOIN system_main.sm_menu sm ON srm.menu_id = sm.menu_id
		WHERE srm.role_id =  ' . $searchValue . '');
		$data = DataTables::make($query)
			->editColumn('created_at', function ($role_menu) {
				return @$role_menu->created_at;
			})

			->editColumn('permission_id', function ($permission) {
				return @$permission->getPermission->name_mn;
			})
			->addColumn('action', function ($role_menu) {
				$actionHtml = "";
				$actionHtml .= '<a href="#" id="" onclick="editRoleMenu(' . $role_menu->role_id . ', ' . $role_menu->menu_id . ')" class="btn btn-icon btn-sm">
								<svg xmlns="http://www.w3.org/2000/svg" version="1.1" xmlns:xlink="http://www.w3.org/1999/xlink" width="16" height="16" x="0" y="0" viewBox="0 0 474.8 474.801" style="enable-background:new 0 0 512 512" xml:space="preserve" class=""><g><path d="M396.283 257.097c-1.14-.575-2.282-.862-3.433-.862-2.478 0-4.661.951-6.563 2.857l-18.274 18.271c-1.708 1.715-2.566 3.806-2.566 6.283v72.513c0 12.565-4.463 23.314-13.415 32.264-8.945 8.945-19.701 13.418-32.264 13.418H82.226c-12.564 0-23.319-4.473-32.264-13.418-8.947-8.949-13.418-19.698-13.418-32.264V118.622c0-12.562 4.471-23.316 13.418-32.264 8.945-8.946 19.7-13.418 32.264-13.418H319.77c4.188 0 8.47.571 12.847 1.714 1.143.378 1.999.571 2.563.571 2.478 0 4.668-.949 6.57-2.852l13.99-13.99c2.282-2.281 3.142-5.043 2.566-8.276-.571-3.046-2.286-5.236-5.141-6.567-10.272-4.752-21.412-7.139-33.403-7.139H82.226c-22.65 0-42.018 8.042-58.102 24.126C8.042 76.613 0 95.978 0 118.629v237.543c0 22.647 8.042 42.014 24.125 58.098 16.084 16.088 35.452 24.13 58.102 24.13h237.541c22.647 0 42.017-8.042 58.101-24.13 16.085-16.084 24.134-35.45 24.134-58.098v-90.797c-.002-3.994-1.915-6.752-5.72-8.278z" fill="#0085ff" opacity="1" data-original="#000000" class=""></path><path d="m467.95 93.216-31.409-31.409c-4.568-4.567-9.996-6.851-16.279-6.851-6.275 0-11.707 2.284-16.271 6.851L219.265 246.532l-75.084-75.089c-4.569-4.57-9.995-6.851-16.274-6.851-6.28 0-11.704 2.281-16.274 6.851l-31.405 31.405c-4.568 4.568-6.854 9.994-6.854 16.277 0 6.28 2.286 11.704 6.854 16.274l122.767 122.767c4.569 4.571 9.995 6.851 16.274 6.851 6.279 0 11.704-2.279 16.274-6.851l232.404-232.403c4.565-4.567 6.854-9.994 6.854-16.274s-2.283-11.706-6.851-16.273z" fill="#0085ff" opacity="1" data-original="#000000" class=""></path></g></svg>
							</a>';
				$actionHtml .= '<a href="#" onclick="deleteRoleMenu(' . $role_menu->menu_id . ')" class="btn btn-icon btn-sm">
								<svg class="w-4 h-4 text-red-600" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 18 20">
									<path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M1 5h16M7 8v8m4-8v8M7 1h4a1 1 0 0 1 1 1v3H6V2a1 1 0 0 1 1-1ZM3 5h12v13a1 1 0 0 1-1 1H4a1 1 0 0 1-1-1V5Z"/>
								</svg>
							</a>';
				return $actionHtml;
			})->rawColumns(['action',])
			->make(true);
		// dd($data);
		return $data;
	}
}
