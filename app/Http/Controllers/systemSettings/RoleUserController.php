<?php

namespace App\Http\Controllers\systemSettings;

use Illuminate\Routing\Controller;
use \View as View;
use \Validator as Validator;
use Illuminate\Http\Request;
use App\Repositories\systemSettings\role_user\RoleUserRepository as role_user;
use App\Models\systemSettings\RoleUser as roleUserModel;

class RoleUserController extends Controller
{
    public $restful = true;
    protected $view_path;

    public function __construct(role_user $role_user)
    {
        $this->view_path = "systemSettings.role_user";
        $this->role_user = $role_user;
    }
    public function index()
    {
        return View::make($this->view_path . '.index');
    }
    public function create()
    {
        return View::make($this->view_path . '.add');
    }
    public function edit($id)
    {
        $role_user = $this->role_user->find($id);
        $data['role_user'] = $role_user;
        return View::make($this->view_path . '.edit', $data);
    }
    public function destroy($id)
    {
        $status = $this->role_user->delete($id);
        return response()->json($status);
    }
    public function store(Request $request)
    {
        $input = $request->input();
        $success = false;
        $validator = Validator::make($input, roleUserModel::rules());
        if ($validator->fails()) {
            $success = false;
        } else {
            $role_user = $this->role_user->create($input);
            if ($role_user) {
                $success = true;
            }
        }
        $returnResponse = array("status" => $success);
        return $returnResponse;
    }
    public function update(Request $request, $id)
    {
        $input = $request->input();
        $success = false;
        $validator = Validator::make($input, roleUserModel::rules());
        if ($validator->fails()) {
            $success = false;
        } else {
            $role_user = $this->role_user->update($id, $input);
            if ($role_user) {
                $success = true;
            }
        }
        $returnResponse = array("status" => $success);
        return $returnResponse;
    }
    public function getListData(Request $request)
    {
        return $this->role_user->getDataTableList($request);
    }
}
