<?php

namespace App\Http\Controllers\settings;

use Illuminate\Routing\Controller as BaseController;
use \View as View;
use Illuminate\Http\Request;
use \Response as Response;
use \Validator as Validator;

//model
use App\Models\settings\LayerCodeClassify as LayerCodeClassifyModel;
use App\Models\settings\LayerType as LayerTypeModel;

//repo
use App\Repositories\settings\layerCodeClassify\LayerCodeClassifyRepository as layerCodeClassifyRepo;
use App\Repositories\settings\layerType\LayerTypeRepository as layerTypeRepo;
use App\Repositories\settings\LayerAttributeRepository as layerAttrRepo;

class LayerCodeClassifyController extends BaseController
{
    public $restful = true;
    protected $view_path;

    public function __construct(layerCodeClassifyRepo $layerCodeClassifyRepo, layerTypeRepo $layerTypeRepo, layerAttrRepo $layerAttrRepo)
    {
        $this->view_path = "layer_code_classify";
        $this->layerCodeClassifyRepo = $layerCodeClassifyRepo;
        $this->layerTypeRepo = $layerTypeRepo;
        $this->layerAttrRepo = $layerAttrRepo;
    }

    public function index()
    {
        $layerCodeClassifies = $this->layerCodeClassifyRepo->getRootLayerCodeClassifies();
        $layerTypes = $this->layerTypeRepo->getRootLayerTypes();

        $data['layerCodeClassifies'] = $layerCodeClassifies;
        $data['layerTypes'] = $layerTypes;

        return View::make($this->view_path . '.index', $data);
    }

    public function create()
    {
        $layerCodeClassifies = $this->layerCodeClassifyRepo->getRootLayerCodeClassifies();
        $layerTypes = $this->layerTypeRepo->getRootLayerTypes();

        $data['layerCodeClassifies'] = $layerCodeClassifies;
        $data['layerTypes'] = $layerTypes;
        return View::make($this->view_path . '.add', $data);
    }

    public function store(Request $request)
    {
        $input = $request->input();
        $success = false;
        $returnResponse = null;
        $validator = Validator::make($input, LayerCodeClassifyModel::rules());
        if ($validator->fails()) {
            $success = false;
        } else {
            $layerCodeClassify = $this->layerCodeClassifyRepo->create($input);
            if ($layerCodeClassify) {
                $success = true;
            }
        }

        if ($success) {
            $returnResponse = array("status" => $success);
        }

        return response()->json($returnResponse);
    }

    public function edit($id)
    {
        $layerCodeClassify = $this->layerCodeClassifyRepo->find($id);
        if (!$layerCodeClassify) {
            return response()->json(['error' => 'Layer classify type not found'], 404);
        }
        if ($layerCodeClassify) {
            $id = $layerCodeClassify->id;
        }
        $layerCodeClassifies = $this->layerCodeClassifyRepo->getRootLayerCodeClassifies();
        $layerTypes = $this->layerTypeRepo->getRootLayerTypes();
        
        //layer code classify's parents
        $hierarchy = [];

        $currentType = $layerCodeClassify;
        while ($currentType) {
            $hierarchy[] = $currentType;
            $currentType = $currentType->parent;
        }
        $hierarchy = array_reverse($hierarchy);

        //layer type's parents
        $layerType = LayerTypeModel::find($layerCodeClassify->layer_type_id);
        $hierarchyLayerType = [];

        $currentLayerType = $layerType;
        while ($currentLayerType) {
            $hierarchyLayerType[] = $currentLayerType;
            $currentLayerType = $currentLayerType->parent;
        }
        $hierarchyLayerType = array_reverse($hierarchyLayerType);

        $radio_type = ($layerCodeClassify->parent_id !== NULL) ? 0 : 1;

        $is_attr = false; 

        if(!empty($layerCodeClassify->attribute_id)){
            $is_attr = true; 
        }
        
        $data['is_attr'] = $is_attr; 
        $data['layerCodeClassify'] = $layerCodeClassify;
        $data['layerCodeClassifies'] = $layerCodeClassifies;
        $data['layerTypes'] = $layerTypes;
        $data['hierarchy'] = $hierarchy;
        $data['hierarchyLayerType'] = $hierarchyLayerType;
        $data['radio_type'] = $radio_type;
        return View::make($this->view_path . '.edit', $data);
    }

    public function editStore(Request $request)
    {
        $input = $request->input();

        $success = true;
        $validator = Validator::make($input, LayerCodeClassifyModel::rules());
        if ($validator->fails()) {
            $success = false;
        } else {
            $this->layerCodeClassifyRepo->update($input);
            $success = true;
        }

        $returnResponse = array("status" => $success);

        return Response::json($returnResponse);
    }

    public function destroy($id)
    {
        $layerCodeClassify = $this->layerCodeClassifyRepo->find($id);
        if ($layerCodeClassify->hasChildren()) {
            $deletedIds = $this->layerCodeClassifyRepo->getChildIdsByParentId($id);
            $this->layerCodeClassifyRepo->deleteByParentId($id);
        } else {
            $deletedIds = [];
        }

        if ($layerCodeClassify) {
            $layerCodeClassify->delete();
            $status = true;
        } else {
            $status = false;
        }

        return response()->json([
            'status' => (bool)$layerCodeClassify,
            'deletedIds' => $deletedIds,
        ]);
    }

    public function getChildRowData(Request $request, $id)
    {
        $childlayerCodeClassifies = $this->layerCodeClassifyRepo->getChildrenWithLayerType($id);
        foreach ($childlayerCodeClassifies as $child) {
            $child->hasChildren = $this->layerCodeClassifyRepo->hasChildLayerCodeClassifies($child->id);
            $child->layer_type_name = $child->layerType ? $child->layerType->name : null;
        }
        return $childlayerCodeClassifies;
    }

    public function getChildTypes($parentId)
    {
        $childTypes = $this->layerCodeClassifyRepo->getLayerCodeClassifiesByParentId($parentId);
        if ($childTypes->isEmpty()) {
            return '';
        }

        $options = '<option value="" selected hidden>Дэд бүлэг сонгох</option>';
        foreach ($childTypes as $type) {
            $options .= "<option value='{$type->id}'>({$type->code}){$type->name}</option>";
        }
        return $options;
    }
    public function show($id)
    {
        $layerCodeClassify = $this->layerCodeClassifyRepo->find($id);

        $data['view_path'] = $this->view_path;
        $data['layerCodeClassify'] = $layerCodeClassify;

        return View::make($this->view_path . '.detail', $data);
    }

    public function getListData(Request $request){
        if ($request->has('parent_id')) {
            // The request is for a child
            $parentId = $request->input('parent_id');
        } else {
            return $this->layerCodeClassifyRepo->getDataTableList($request);
        }
    }

    public function getLayerType($id){
        $selectedLayerCodeClassify = LayerCodeClassifyModel::find($id);
        $layerType = LayerTypeModel::find($selectedLayerCodeClassify->layer_type_id);
        $options = "<option id='select_layer_type' value='{$layerType->id}'>{$layerType->name}</option>";

        return $options;
    }

    public function getLayerAttribute(Request $request){
        $parent_layer_type_id = $request->input('parent_layer_type_id');
        $child_layer_type_id = $request->input('child_layer_type_id');
        $attribute_id = $request->input('attribute_id');

        $has_attribute_id = false;

        if(!empty($attribute_id)){
            $data['attr_id'] = $attribute_id;
            $has_attribute_id = true;
        }

        if(empty($child_layer_type_id)){
            if(empty($parent_layer_type_id)){
                return response()->json([
                    'success' => false,
                    'message' => 'Давхаргын төрөл сонгоно уу',
                    'has_attribute_id' => $has_attribute_id
                ]);
            } else {
                $layer_type_id = $parent_layer_type_id;
            }
        } else {
            $layer_type_id = $child_layer_type_id;
        }

        $attributes = $this->layerAttrRepo->getAttributesByLayerTypeId($layer_type_id); 

        $data['attributes'] = $attributes;

        if (!empty($attributes)) {
            return response()->json([
                'success' => true,
                'message' => 'Аттрибут олдсон', 
                'data' => $attributes,
                'attr_id' => $attribute_id,
                'has_attribute_id' => $has_attribute_id
            ]);
        } else {
            return response()->json([
                'success' => false,
                'message' => 'Аттрибут олдсонгүй',
                'data' => [],
                'has_attribute_id' => $has_attribute_id
            ]);
        }
    }
}
