<?php

namespace App\Http\Controllers\systemSettings;

use Illuminate\Routing\Controller;
use \View as View;
use DB;
use \Validator as Validator;
use Illuminate\Http\Request;
use App\Repositories\systemSettings\role_layer_type\RoleLayerTypeRepository as role_layer_type;
use App\Models\systemSettings\RoleLayerType as roleLayerTypeModel;

class RoleLayerTypeController extends Controller
{
    public $restful = true;
    protected $view_path;
    public function __construct(role_layer_type $role_layer_type)
    {
        $this->view_path = "systemSettings.role_layer_type";
        $this->role_layer_type = $role_layer_type;
    }
    public function index($id)
    {
        $data["role_id"] = $id;
        return View::make($this->view_path . '.index', $data);
    }
    public function create()
    {
        return View::make($this->view_path . '.add');
    }
    public function edit($id)
    {
        $role_layer_type = $this->role_layer_type->find($id);
        $data['role_layer_type'] = $role_layer_type;
        return View::make($this->view_path . '.edit', $data);
    }
    public function destroy($id)
    {
        $status = $this->role_layer_type->delete($id);
        return response()->json($status);
    }
    public function store(Request $request)
    {
        $input = $request->input();
        $success = false;
        $validator = Validator::make($input, roleLayerTypeModel::rules());
        if ($validator->fails()) {
            $success = false;
        } else {
            $role_layer_type = $this->role_layer_type->create($input);
            if ($role_layer_type) {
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
        $validator = Validator::make($input, roleLayerTypeModel::rules());
        if ($validator->fails()) {
            $success = false;
        } else {
            $role_layer_type = $this->role_layer_type->update($id, $input);
            if ($role_layer_type) {
                $success = true;
            }
        }
        $returnResponse = array("status" => $success);
        return $returnResponse;
    }
    public function getListData(Request $request, $id)
    {
        return $this->role_layer_type->getDataTableList($request, $id);
    }
}
