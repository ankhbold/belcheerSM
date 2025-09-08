<?php

namespace App\Http\Controllers\systemSettings;

use Illuminate\Routing\Controller;
use \View as View;
use \Validator as Validator;
use Illuminate\Http\Request;
use App\Repositories\systemSettings\menu\MenuRepository as menu;
use App\Models\systemSettings\Menu as MenuModel;

class MenuController extends Controller
{
    public $restful = true;
    protected $view_path;

    public function __construct(menu $menu)
    {
        $this->view_path = "systemSettings.menu";
        $this->menu = $menu;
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
        $menu = $this->menu->find($id);

        $data['menu'] = $menu;
        return View::make($this->view_path . '.edit', $data);
    }
    public function destroy($id)
    {
        $status = $this->menu->delete($id);
        return response()->json($status);
    }
    public function store(Request $request)
    {
        $input = $request->input();
        $success = false;

        $validator = Validator::make($input, MenuModel::rules());
        if ($validator->fails()) {
            $success = false;
        } else {
            $menu = $this->menu->create($input);

            if ($menu) {
                $success = true;
            }
        }
        $returnResponse = array("status" => $success);
        return $returnResponse;
    }
    public function update(Request $request, $id)
    {
        $input = $request->input();
        // dd($input);
        $success = false;
        $validator = Validator::make($input, MenuModel::rules());
        if ($validator->fails()) {
            $success = false;
        } else {
            $menu = $this->menu->update($id, $input);
            if ($menu) {
                $success = true;
            }
        }
        $returnResponse = array("status" => $success);
        return $returnResponse;
    }
    public function getListData(Request $request)
    {
        return $this->menu->getDataTableList($request);
    }
}
