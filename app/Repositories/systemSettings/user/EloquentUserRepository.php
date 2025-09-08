<?php

namespace App\Repositories\systemSettings\user;

use DataTables;
use App\Models\User as User;
use App\Models\systemSettings\RoleUser as roleUserModel;
use App\Models\systemSettings\Role as roleModel;
use \Session;

class EloquentUserRepository implements UserRepository
{
    public function find($id)
    {
        return User::find($id);
    }
    public function findPerson($person_id)
    {
        $user = User::where('person_id', $person_id);

        $user->roleUserModel()->delete();
        return $user;
    }
    public function all()
    {
        return User::all();
    }
    public function findByUsernamePassword($username, $password)
    {
        $query = User::where('password', md5($password))->where('username', $username);
        $user = $query->first();
        return $user;
    }
    public function create($input)
    {
        $user = new User;
        $user->firstname = @$input['firstname'];
        $user->lastname = @$input['lastname'];
        $user->phone = @$input['phone'];
        $user->register = @$input['register'];
        $user->position = @$input['position_type_id'];
        $user->email = @$input['email'];
        $user->role = @$input['role'];
        $user->username = @$input['username'];
        $user->password = md5(@$input['password']);
        $user->password_confirm = bcrypt(@$input['password_confirm']);
        $user->person_id = @$input['person_id'];
        $user->log_in_pro_company_id = @$input['prof_company_id'];
        $user->created_by = \Auth::user()->id;
        $user->save();
        $role_user = new roleUserModel();
        $role_user->user_id = $user->id;
        $role_user->role_id = @$input['role'];
        $role_user->save();
        return $user;
    }
    public function delete($person_id)
    {
        try {
            $users = User::where('person_id', $person_id)->get();
            if ($users->isEmpty()) {
                return response()->json(['success' => false, 'message' => 'User not found'], 404);
            }

            foreach ($users as $user) {
                // Delete associated roleUserModel records
                $user->roleUserModel()->delete();
            }

            // Now you can delete the user records
            $users->each->delete();

            return response()->json(['success' => true, 'message' => 'Records deleted successfully']);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }
    public function update($id, $input)
    {
        $User = User::find($id);
        $User->username = @$input['username'];
        $User->firstname = @$input['firstname'];
        $User->lastname = @$input['lastname'];
        $User->email = @$input['email'];
        $User->phone = @$input['phone'];
        $User->register = @$input['register'];
        $User->save();
        return $User;
    }
    public function getDatatableList($searchData)
    {
        $searchValue = $searchData->get('user_search');
        $query = User::query();
        if (!empty($searchValue)) {
            $query->where(function ($subQuery) use ($searchValue) {
                $subQuery->where('username', 'like', '%' . $searchValue . '%')
                    ->orWhere('firstname', 'like', '%' . $searchValue . '%')
                    ->orWhere('lastname', 'like', '%' . $searchValue . '%')
                    ->orWhere('email', 'like', '%' . $searchValue . '%')
                    ->orWhere('phone', 'like', '%' . $searchValue . '%')
                    ->orWhere('register', 'like', '%' . $searchValue . '%');
            });
        }
        $data = DataTables::of($query)
            ->editColumn('created_at', function ($User) {
                return @$User->created_at;
            })
            ->addColumn('action', function ($User) {
                $actionHtml = "";
                $actionHtml = "";
                $actionHtml .= '<a href="#" onclick="editUser(' . $User->id . ')" class="btn btn-icon btn-sm">
								<svg class="w-4 h-4 text-green-600" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 20 20">
									<path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 17v1a.97.97 0 0 1-.933 1H1.933A.97.97 0 0 1 1 18V5.828a2 2 0 0 1 .586-1.414l2.828-2.828A2 2 0 0 1 5.828 1h8.239A.97.97 0 0 1 15 2M6 1v4a1 1 0 0 1-1 1H1m13.14.772 2.745 2.746M18.1 5.612a2.086 2.086 0 0 1 0 2.953l-6.65 6.646-3.693.739.739-3.692 6.646-6.646a2.087 2.087 0 0 1 2.958 0Z"/>
								</svg>
							</a>';
                $actionHtml .= '<a href="#" onclick="deleteUser(' . $User->id . ')" class="btn btn-icon btn-sm">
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
