<?php

namespace App\Http\Controllers\systemSettings;

use Illuminate\Routing\Controller;
use \View as View;
use \Validator as Validator;
use Illuminate\Http\Request;
use App\Repositories\systemSettings\codelist\CodelistRepository as codelist;
use App\Models\systemSettings\codelist as CodelistModel;

class CodelistController extends Controller
{
    public $restful = true;
    protected $view_path;

    public function __construct(codelist $codelist)
    {
        $this->view_path = "systemSettings.codelist";
        $this->codelist = $codelist;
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
        $codelist = $this->codelist->find($id);
        $data['codelist'] = $codelist;
        return View::make($this->view_path . '.edit', $data);
    }
    public function destroy($id)
    {
        $status = $this->codelist->delete($id);
        return response()->json($status);
    }
    public function store(Request $request)
    {
        $input = $request->input();
        $success = false;

        $validator = Validator::make($input, CodelistModel::rules());
        if ($validator->fails()) {
            $success = false;
        } else {
            $codelist = $this->codelist->create($input);

            if ($codelist) {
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
        $validator = Validator::make($input, CodelistModel::rules());
        if ($validator->fails()) {
            $success = false;
        } else {
            $codelist = $this->codelist->update($id, $input);

            if ($codelist) {
                $success = true;
            }
        }

        $returnResponse = array("status" => $success);
        return $returnResponse;
    }

    public function getListData(Request $request)
    {
        if ($request->has('parent_id')) {
            $parentId = $request->input('parent_id');
        } else {
            return $this->codelist->getDataTableList($request);
        }
    }
    public function getChildRowData(Request $request, $id)
    {

        $childLayerTypes = $this->codelist->getCodelistByParentId($id);
        foreach ($childLayerTypes as $child) {
            $child->hasChildren = $this->codelist->hasChildCodelist($child->id);
        }
        return $childLayerTypes;
    }
}