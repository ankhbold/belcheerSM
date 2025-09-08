<?php

namespace App\Http\Controllers\systemSettings;

use Illuminate\Routing\Controller;
use \View as View;
use \Validator as Validator;
use Illuminate\Http\Request;
use App\Repositories\systemSettings\permission\PermissionRepository as permission;
use App\Models\systemSettings\Permission as permissionModel;

class PermissionController extends Controller
{
    public $restful = true;
    protected $view_path;

    public function __construct(permission $permission)
    {
        $this->view_path = "systemSettings.permission";
        $this->permission = $permission;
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
        $permission = $this->permission->find($id);
        $data['permission'] = $permission;
        return View::make($this->view_path . '.edit', $data);
    }
    public function destroy($id)
    {
        $status = $this->permission->delete($id);
        return response()->json($status);
    }
    public function store(Request $request)
    {
        $input = $request->input();
        $success = false;
        $validator = Validator::make($input, permissionModel::rules());
        if ($validator->fails()) {
            $success = false;
        } else {
            $permission = $this->permission->create($input);

            if ($permission) {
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
        $validator = Validator::make($input, permissionModel::rules());
        if ($validator->fails()) {
            $success = false;
        } else {
            $permission = $this->permission->update($id, $input);
            if ($permission) {
                $success = true;
            }
        }
        $returnResponse = array("status" => $success);
        return $returnResponse;
    }
    public function getListData(Request $request)
    {
        return $this->permission->getDataTableList($request);
    }
}
