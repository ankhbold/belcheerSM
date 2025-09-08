<?php

namespace App\Http\Controllers\systemSettings;

use App\Models\settings\LayerType;
use App\Models\legal_entities\LegalEntities;
use Illuminate\Routing\Controller;
use \View as View;
use \Validator as Validator;
use Illuminate\Http\Request;
use App\Repositories\systemSettings\api\ApiRepository as api;
use App\Models\systemSettings\Api as ApiModel;

class ApiController extends Controller
{
    public $restful = true;
    protected $view_path;

    public function __construct(api $api)
    {
        $this->view_path = "systemSettings.api";
        $this->api = $api;
    }

    public function index()
    {
        return View::make($this->view_path . '.index');
    }

    public function create()
    {
        $layerTypes = $this->api->layerTypes();

        $data['layerTypes'] = $layerTypes;

        return View::make($this->view_path . '.add', $data);
    }

    public function edit($id)
    {
        $api = $this->api->find($id);
        $layerTypes = $this->api->layerTypes();

        $parentId = $this->api->LayerType1();
        $data['parentId'] = $parentId[0]-> parent_id;
        $data['layerTypes'] = $layerTypes;
        $data['api']=$api; 
        return View ::make($this->view_path . '.edit', $data);

    
    }
    public function destroy($id)
    {
        $status = $this->api->delete($id);
        return response()->json($status);
    }
     
    public function store(Request $request)
    {
        $input = $request->input();
        $success = false;
        $validator = Validator::make($input, ApiModel::rules());
        if($validator->fails()){
            $success = false;
        }else{
            $api = $this->api->create($input);

            if($api){
                $success = true;
            }
        }

        $returnResponse = array("status" => $success);
        return $returnResponse;
    }
    public function update(Request $request , $id)
    {
        $input = $request->input();
        $success = false;

        $validator = Validator::make($input, ApiModel::rules());
        if($validator->fails()){
            $success = false;
        }
        else{
            $api = $this->api->update($id, $input);

            if($api){
                $success = true;
            }
        }

        $returnResponse = array("status" => $success);
        return $returnResponse;
    }

    public function getListData(Request $request){
        return $this->api->getDataTableList($request);
    }
}
