<?php

namespace App\Http\Controllers\systemSettings;

use Illuminate\Routing\Controller;
use \View as View;
use \Validator as Validator;
use Illuminate\Http\Request;
use App\Repositories\systemSettings\role_permission\RolePermissionRepository as role_permission;
use App\Models\systemSettings\RolePermission as rolePermissionModel;

class RolePermissionController extends Controller
{
    public $restful = true;
    protected $view_path;
    public function __construct(role_permission $role_permission)
    {
        $this->view_path = "systemSettings.role_permission";
        $this->role_permission = $role_permission;
    }
    public function index()
    {
        return View::make($this->view_path . '.index');
    }
    public function create()
    {
        return View::make($this->view_path . '.add');
    }
    public function edit($role_id, $menu_id)
    {
        $role_permission = $this->role_permission->findRole($role_id, $menu_id);
        $data['role_permission'] = $role_permission;
        return View::make('systemSettings.role_menu.test', $data);
    }
    public function destroy($id)
    {
        $status = $this->role_permission->delete($id);
        return response()->json($status);
    }
    public function store(Request $request)
    {
        $input = $request->input();
        $success = false;

        $validator = Validator::make($input, rolePermissionModel::rules());
        if ($validator->fails()) {
            $success = false;
        } else {
            $role_permission = $this->role_permission->create($input);

            if ($role_permission) {
                $success = true;
            }
        }
        $returnResponse = array("status" => $success);
        return $returnResponse;
    }
    public function update(Request $request, $id)
    {
        $input = $request->input();
        // dd($input, $id);
        $success = false;
        $validator = Validator::make($input, rolePermissionModel::rules());
        if ($validator->fails()) {
            $success = false;
        } else {
            $role_permission = $this->role_permission->update($id, $input);
            if ($role_permission) {
                $success = true;
            }
        }
        $returnResponse = array("status" => $success);
        return $returnResponse;
    }
    public function getListData(Request $request)
    {
        return $this->role_permission->getDataTableList($request);
    }
}
