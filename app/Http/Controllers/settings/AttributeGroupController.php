<?php

namespace App\Http\Controllers\settings;

use DB;
use Illuminate\Routing\Controller as BaseController;
use \View as View;
use Illuminate\Http\Request;
use App\Models\settings\Attribute_group as AttributeGroupModel;
use App\Repositories\settings\AttributeGroupRepository as attribute_group;
use App\Models\settings\Attribute_group_map;
use \Response as Response;
use \Validator as Validator;


class AttributeGroupController extends BaseController
{
    public $restful = true;
    protected $view_path;

    public function __construct(attribute_group $attribute_group)
    {
        $this->view_path = "attribute_group";
        $this->attribute_group = $attribute_group;
    }

    public function index(Request $request)
    {
        $searchQuery = $request->input('search');
        $attribute_group = $this->attribute_group->searchAttributeGroup($searchQuery);
        return view($this->view_path . '.index', compact('attribute_group'));
    }
    public function create()
    {
        $attribute_groups = $this->attribute_group->attributeGroups();

        $data['attribute_groups'] = $attribute_groups;

        return View::make($this->view_path . '.add', $data);
    }

    public function store(Request $request)
    {
        $input = $request->input();

        $success = false;
        $returnResponse = null;
        $validator = Validator::make($input, AttributeGroupModel::rules());
        $attribute_group = $this->attribute_group->create($input);

        return response()->json($returnResponse);
    }

    public function edit($id)
    {
        $attribute_group = $this->attribute_group->find($id);

        if (!$attribute_group) {
            
            abort(404);
        }

        return view($this->view_path . '.edit', compact('attribute_group'));
    }
    public function editStore(Request $request)
    {
        $input = $request->input();
        $rules = [
        ];
    
        $validator = Validator::make($input, $rules);
    
        if ($validator->fails()) {
            return response()->json(['status' => false, 'message' => 'Validation failed'], 422);
        }
        $id = $request->input('id');
    
        $success = $this->attribute_group->update($input, $id);
    
        $returnResponse = ['status' => $success];
    
        return response()->json($returnResponse);
    }

    public function destroy($id)
    {
        $status = $this->attribute_group->delete($id);

        return response()->json($status);
    }

    public function getListData(Request $request)
    {
        return $this->attribute_group->getDatatableList($request);
    }
    
    public function show($id)
    {
        $attribute_group = $this->attribute_group->find($id);
        $data['view_path'] = $this->view_path;
        $data['attribute_group'] = $attribute_group;

        return View::make($this->view_path.'.index', $data);
    }
    
}
