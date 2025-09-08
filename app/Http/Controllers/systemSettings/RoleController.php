<?php

namespace App\Http\Controllers\systemSettings;

use App\Models\systemSettings\Role as roleModel;
use App\Repositories\systemSettings\role\RoleRepository as role;
use \View as View;
use DB;
use Illuminate\Routing\Controller;
use \Validator as Validator;
use Illuminate\Http\Request;

class RoleController extends Controller
{
    public $restful = true;
    protected $view_path;

    public function __construct(role $role)
    {
        $this->view_path = "systemSettings.role";
        $this->role = $role;
    }
    public function index()
    {
        return View::make($this->view_path . '.index');
    }
    public function create()
    {
        return View::make($this->view_path . '.add');
    }
    public function general()
    {
        return View::make($this->view_path . '.general');
    }
    public function destroy($id)
    {
        $role = roleModel::find($id);
        if ($role) {
            $role->delete();
            return response()->json(true);
        } else {
            return response()->json(false);
        }
    }
    public function store(Request $request)
    {
        $input = $request->input();
        $success = false;
        $validator = Validator::make($input, roleModel::rules());
        if ($validator->fails()) {
            $success = false;
        } else {
            $role = $this->role->create($input);
            if ($role) {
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
        $validator = Validator::make($input, roleModel::rules());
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
        return $this->role->getDataTableList($request);
    }
    public function registerInfo(Request $request)
    {
        return View::make($this->view_path . '.tab_general');
    }
    public function editDetails($id)
    {
        $role = roleModel::find($id);
        $data['role'] = $role;
        return View::make($this->view_path . '.tab1', $data);
    }
    public function delete($id)
    {
        $status = $this->role->delete($id);
        return response()->json($status);
    }
}
