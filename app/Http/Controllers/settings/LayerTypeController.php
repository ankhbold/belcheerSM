<?php

namespace App\Http\Controllers\settings;

use Illuminate\Routing\Controller as BaseController;
use \View as View;
use Illuminate\Http\Request;
use \Validator as Validator;
//model
use App\Models\settings\LayerType as LayerTypeModel;
//repo
use App\Repositories\systemSettings\codelist\EloquentCodelistRepository as codelistRepo;
use App\Repositories\settings\layerType\LayerTypeRepository as layerTypeRepo;
use \Session;

class LayerTypeController extends BaseController
{
    public $restful = true;
    protected $view_path;

    public function __construct(layerTypeRepo $layerTypeRepo, codelistRepo $codelistRepo)
    {
        $this->view_path = "layer_type";
        $this->layerTypeRepo = $layerTypeRepo;
        $this->codelistRepo = $codelistRepo;
    }

    public function index()
    {
        return View::make($this->view_path . '.index');
    }
    public function refreshLayers() {
        Session::forget('layers');
        return redirect()->action('WebController@home');
    }

    public function create()
    {
        $layerTypes = $this->layerTypeRepo->getRootLayerTypes();    
        $data['layerTypes'] = $layerTypes;
        return View::make($this->view_path . '.add', $data);
    }

    public function store(Request $request)
    {
        $input = $request->input();
        $success = false;
        $returnResponse = null;
        $validator = Validator::make($input, LayerTypeModel::rules());

        if ($validator->fails()) {
            $success = false;
        } else {
            $layerType = $this->layerTypeRepo->create($input);
            if(!$request->file('image64') && $layerType->image64 !=="null" ) {
                $layerType->image64 = null;
                $layerType->save();
            } elseif ($request->hasFile("image64")) {
                $image = $request->file("image64");
                $base64Image = base64_encode(file_get_contents($image));
                $imagePath = 'data:image/png;base64,' . $base64Image;
                $layerType->image64 = $imagePath;
                $layerType->save();
            }

            if ($layerType) {
                $success = true;
                $this->refreshLayers();
            }
        }

        if ($success) {
            $returnResponse = array("status" => $success);
        }

        return response()->json($returnResponse);
    }

    public function edit($id)
    {
        $layerType = LayerTypeModel::find($id);

        if (!$layerType) {
            return response()->json(['error' => 'Layer type not found'], 404);
        }

        $radio_type = ($layerType->parent_id !== null) ? 0 : 1;

        $hierarchy = [];
        $currentType = $layerType;
        while ($currentType) {
            $hierarchy[] = $currentType;
            $currentType = $currentType->parent;
        }
        $hierarchy = array_reverse($hierarchy);

        $layerTypes = $this->layerTypeRepo->getRootLayerTypes();

        $data = [
            'layerType' => $layerType,
            'radio_type' => $radio_type,
            'layerTypes' => $layerTypes,
            'hierarchy' => $hierarchy
        ];

        return View::make($this->view_path . '.edit', $data);
    }


    public function update(Request $request)
    {
        $input = $request->input();
      
        if ($input['layer'] == "add_layer") {
            $test = $input['layer_type_id'];
            $test = LayerTypeModel::find($test);
            $bb = $test->parent;
            $input['parent_id'] = $bb->id;
        }

        $id = $request->input('layer_type_id');
        $layerType = $this->layerTypeRepo->find($id);

        if (!$layerType) {
            return response()->json(['error' => 'Layer type not found!'], 404);
        }

        $validator = Validator::make($input, LayerTypeModel::rules());
        if ($validator->fails()) {
            $success = false;
        } else {
            $layerType = $this->layerTypeRepo->update($input);
            $image = LayerTypeModel::find($id);

            if ($request->hasFile('image64')) {
                if(!$request->file('image64') && $image->image64 !=="null" ){
                    $layerType->image64 = null;
                    $layerType->save();
                } else if ($request->hasFile("image64")) {
                    $image = $request->file("image64");
                    $base64Image = base64_encode(file_get_contents($image));
                    $imagePath = 'data:image/png;base64,' . $base64Image;
                    $layerType->image64 = $imagePath;
                    $layerType->save();
                }
            } else if ($request->input('image_removed') == '1') {
                $layerType->image64 = null;
                $layerType->save();
            } else if(!$request->file('image64') && !$image->image64 ){
                $layerType->save();
            } else if(!$request->file('image64') &&  $image->image64 !=="null" ) {
                $layerType->save();
            }

            if ($layerType) {
                $success = true;
                $this->refreshLayers();
            }
        }

        if ($success) {
            $returnResponse = array("status" => $success);
        }

        return response()->json($returnResponse);
    }

    public function destroy($id)
    {
        $layerType = $this->layerTypeRepo->find($id);
    
        if ($layerType) {
            $deletedIds = $this->recursiveDelete($layerType);
            $status = true;
        } else {
            $deletedIds = [];
            $status = false;
        }
        $this->refreshLayers();

        return response()->json([
            'status' => $status,
            'deletedIds' => $deletedIds,
        ]);
    }

    private function recursiveDelete($layerType)
    {
        $deletedIds = [];
        if ($layerType->hasChildren()) {
            $children = $this->layerTypeRepo->getLayerTypeByParentId($layerType->id);
            foreach ($children as $child) {
                $deletedIds = array_merge($deletedIds, $this->recursiveDelete($child));
            }
        }
        $deletedIds[] = $layerType->id;
        $layerType->delete();

        return $deletedIds;
    }

    public function getListData(Request $request)
    {
        return $this->layerTypeRepo->getDatatableList($request);
    }

    public function getChildRowData(Request $request, $id)
    {

        $childLayerTypes = $this->layerTypeRepo->getLayerTypeByParentId($id);
        foreach ($childLayerTypes as $child) {
            $child->hasChildren = $this->layerTypeRepo->hasChildLayerTypes($child->id);
        }
        return $childLayerTypes;
    }

    public function getChildTypes($parentId)
    {
        $childTypes = $this->layerTypeRepo->getChildLayerType($parentId);
        if ($childTypes->isEmpty()) {
            return '';
        }

        $options = '<option value="" disabled selected hidden>Дэд давхаргын төрөл сонгох</option>';
        foreach ($childTypes as $type) {
            $options .= "<option value='{$type->id}'>{$type->name}</option>";
        }

        return $options;
    }
}
