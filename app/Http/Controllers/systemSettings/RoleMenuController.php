<?php

namespace App\Http\Controllers\systemSettings;

use Illuminate\Routing\Controller;
use \View as View;
use \Validator as Validator;
use Illuminate\Http\Request;
use App\Repositories\systemSettings\role_menu\RoleMenuRepository as role_menu;
use App\Models\systemSettings\RoleMenu as roleMenuModel;
use App\Models\systemSettings\Menu as MenuModel;
use App\Models\systemSettings\Role as RoleModel;


class RoleMenuController extends Controller
{
    public $restful = true;
    protected $view_path;
    public function __construct(role_menu $role_menu)
    {
        $this->view_path = "systemSettings.role_menu";
        $this->role_menu = $role_menu;
    }
    public function index()
    {
        return View::make($this->view_path . '.index');
    }
    public function create()
    {
        // dd($this->role_menu);
        $role_menu = MenuModel::all();
        $roles = RoleModel::all();
        $data['role_menu'] = $role_menu;
        $data['roles'] = $roles;
        return View::make($this->view_path . '.add', $data);
    }
    public function edit($id)
    {
        $role_menu = $this->role_menu->find($id);
        $data['role_menu'] = $role_menu;
        return View::make($this->view_path . '.edit', $data);
    }
    // public function destroy($id)
    // {
    //     $roleMenu = roleMenuModel::find($id);
    //     if ($roleMenu) {
    //         $status = $this->role_menu->delete($id);
    //         return $status;
    //     } else {
    //         return null;
    //     }
    // }
    public function destroy($id)
    {
        $status = $this->role_menu->delete($id);

        return response()->json($status);
    }
    public function store(Request $request)
    {
        $input = $request->input();
        // dd($input);
        $success = false;
        $validator = Validator::make($input, roleMenuModel::rules());
        if ($validator->fails()) {
            $success = false;
        } else {
            $role_menu = $this->role_menu->create($input);
            if ($role_menu) {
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
        $validator = Validator::make($input, roleMenuModel::rules());
        if ($validator->fails()) {
            $success = false;
        } else {
            $role_menu = $this->role_menu->update($id, $input);
            if ($role_menu) {
                $success = true;
            }
        }
        $returnResponse = array("status" => $success);
        return $returnResponse;
    }
    public function getListData(Request $request)
    {
        return $this->role_menu->getDataTableList($request);
    }
}
