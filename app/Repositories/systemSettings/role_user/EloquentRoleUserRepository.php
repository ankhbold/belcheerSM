<?php

namespace App\Repositories\systemSettings\role_user;

use App\Models\systemSettings\Role;
use App\Models\User as User;
use App\Repositories\systemSettings\role_user\RoleUserRepository;
use App\Models\systemSettings\RoleUser;
use DataTables;

class EloquentRoleUserRepository implements RoleUserRepository
{
	public function find($id)
	{
		return RoleUser::find($id);
	}
	public function all()
	{
		return RoleUser::all();
	}
	public function create($input)
	{
		$role_user = new RoleUser();
		$role_user->role_id = @$input['role_id'];
		$role_user->user_id = $user->id;
		$role_user->save();
		return $role_user;
	}
	public function saveUserRole($input)
	{
		$role_user = new RoleUser();
		$role_user->role_id = @$input['role_id'];
		$role_user->user_id = @$input['user_id'];
		$role_user->save();
		return $role_user;
	}
	public function update($id, $input)
	{
		$role_user = RoleUser::find($id);
		$role_user->role_id = @$input['role_id'];
		$role_user->user_id = @$input['user_id'];
		$role_user->save();
		return $role_user;
	}
	public function delete($id)
	{
		$role_user = RoleUser::find($id);
		return $role_user->delete();
	}
	public function getDatatableList($searchData)
	{
		$searchValue = $searchData->get('role_user_search');
		$query = RoleUser::query();
		if (!empty($searchValue)) {
			$query->where(function ($subQuery) use ($searchValue) {
				$subQuery->where('role_id', 'like', '%' . $searchValue . '%')
					->orWhere('user_id', 'like', '%' . $searchValue . '%');
			});
		}
		$data = DataTables::of($query)
			->editColumn('created_at', function ($role_user) {
				return @$role_user->created_at;
			})
			->editColumn('role_id', function ($role_user) {
				return optional($role_user->getRole)->name;
			})
			->addColumn('action', function ($role_user) {
				$actionHtml = "";
				$actionHtml .= '<a href="#" onclick="editRoleUser(' . $role_user->id . ')" class="btn btn-icon btn-sm">
								<svg class="w-4 h-4 text-green-600" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 20 20">
									<path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 17v1a.97.97 0 0 1-.933 1H1.933A.97.97 0 0 1 1 18V5.828a2 2 0 0 1 .586-1.414l2.828-2.828A2 2 0 0 1 5.828 1h8.239A.97.97 0 0 1 15 2M6 1v4a1 1 0 0 1-1 1H1m13.14.772 2.745 2.746M18.1 5.612a2.086 2.086 0 0 1 0 2.953l-6.65 6.646-3.693.739.739-3.692 6.646-6.646a2.087 2.087 0 0 1 2.958 0Z"/>
								</svg>
							</a>';
				$actionHtml .= '<a href="#" onclick="deleteRoleUser(' . $role_user->id . ')" class="btn btn-icon btn-sm">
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
