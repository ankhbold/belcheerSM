<?php

namespace App\Http\Controllers\pasture;

//repo
use App\Repositories\baseLayers\BaseLayersRepository as baseLayersRepo;
use App\Repositories\systemSettings\codelist\CodelistRepository as codelistRepo;
use App\Repositories\pasture\CapacityLayerMapRepository as capacityLayerMapRepo;

//model
use App\Models\settings\LayerCodeClassify;
use App\Models\pasture\CapacityLayerMap as capacityLayerMap;

use Illuminate\Routing\Controller;
use \View as View;
use \Validator as Validator;
use Illuminate\Http\Request;
use Config;

class CapacityLayerMapController extends Controller
{
    public $restful = true;
    protected $view_path;

    public function __construct(capacityLayerMapRepo $capacityLayerMapRepo, baseLayersRepo $baseLayersRepo, codelistRepo $codelistRepo)
    {
        $this->view_path = "capacity_order.capacity_layer_map";
        $this->capacityLayerMapRepo = $capacityLayerMapRepo;
        $this->baseLayersRepo = $baseLayersRepo;
        $this->codelistRepo = $codelistRepo;
    }

    public function index($capacityOrderId)
    {
        $data['capacityOrderId'] = $capacityOrderId;
        return View::make($this->view_path . '.index', $data);
    }

    public function create()
    {
        $seasons = $this->codelistRepo->findByParentId(Config::get('codelists.codelist')['season']);
        $data['seasons'] = $seasons;
        return View::make($this->view_path . '.add', $data);
    }

    public function store(Request $request, $id){
        $input = $request->input();
        $success = false;
        $message = '';
        $validator = Validator::make($input, capacityLayerMap::rules());
        if ($validator->fails()) {
            $success = false;
            $message = 'Validation failed';
        } else {
            $input['capacity_order_id'] = $id;
            $capacityLayerMap = $this->capacityLayerMapRepo->create($input);
            if ($capacityLayerMap) {
                $success = true;
                $message = 'Мэдээллийг амжилттай хадгаллаа';
            }
        }
        $returnResponse = array("status" => $success, "message"=> $message);
        return $returnResponse;
    }

    public function storeLocation(Request $request)
    {
        $returnMessage = 'Амжилттай';

        $input = $request->input();
        $layerCodeClassify = LayerCodeClassify::find(473);
        $input['layer_code_classify_id'] = 473;
        $input['layer_type_id'] = 146;
        $input['name'] = $layerCodeClassify->name;
        $input['geometry_type'] = 'point';
        $success = false;

        $rules = [
            'coords' => 'required',
        ];
        $validator = Validator::make($input, $rules);
        if ($validator->fails()) {
            $success = false;
            $errors = $validator->errors();
            return response()->json(['status' => $success, 'errors' => $errors]);
        } else {
            $result = $this->baseLayersRepo->create($input);
            $baseLayerData = $result->getData();

            if (isset($baseLayerData->data->baseLayer->id)) {
                $input['geom_id'] = $baseLayerData->data->baseLayer->id;
                $location = $this->capacityLayerMapRepo->addLocationPoint($input);
            
                if($location){
                    $success = true;
                }
            } else {
                $returnMessage = 'base_layer id байхгүй байна';
                $status = false;
            }
        }

        $returnResponse = [
            "status" => $success,
            "message" => $returnMessage
        ];
        return $returnResponse;
    }


    public function general()
    {
        return View::make($this->view_path . '.general');
    }

    public function edit($id)
    {
        $capacityLayerMapRepo = $this->capacityLayerMapRepo->find($id);
        $data['capacityLayerMapRepo']=$capacityLayerMapRepo;
        return View ::make($this->view_path . '.edit', $data);
    }

    public function getListData(Request $request, $capacityOrderId){
        return $this->capacityLayerMapRepo->getDataTableList($request, $capacityOrderId);
    }

    public function destroy($id)
    {
        $status = $this->capacityLayerMapRepo->delete($id);
        return response()->json($status);
    }
}
