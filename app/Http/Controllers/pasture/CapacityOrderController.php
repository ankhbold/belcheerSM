<?php

namespace App\Http\Controllers\pasture;

//repo

use App\Models\pasture\CapacityLayerMap;
use App\Repositories\pasture\CapacityOrderRepository as capacityOrder;
use App\Repositories\baseLayers\BaseLayersRepository as baseLayersRepo;
use App\Repositories\pasture\capacityOrderPersonGroup\CapacityOrderPersonGroupRepository as capOrderPersonGroupRepo;
use App\Repositories\pasture\CapacityLayerMapRepository as capLayerMapRepo;
use App\Repositories\rancherHousehold\RancherHouseholdRepository as rancherHouseholdRepo;
use App\Repositories\systemSettings\codelist\CodelistRepository as codelistRepo;

//models
use App\Models\pasture\CapacityOrder as capacityOrderModel;
use App\Models\systemSettings\Codelist;
use App\Models\pasture\CapacityOrderPersonGroup;

//other
use Config;
use DB;
use Illuminate\Routing\Controller;
use \View as View;
use \Validator as Validator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use DataTables;

class CapacityOrderController extends Controller
{
    public $restful = true;
    protected $view_path;

    public function __construct(capacityOrder $capacityOrder, baseLayersRepo $baseLayersRepo, capOrderPersonGroupRepo $capOrderPersonGroupRepo, codelistRepo $codelistRepo, rancherHouseholdRepo $rancherHouseholdRepo, capLayerMapRepo $capLayerMapRepo)
    {
        $this->view_path = "capacity_order";
        $this->capacityOrder = $capacityOrder;
        $this->baseLayersRepo = $baseLayersRepo;
        $this->capOrderPersonGroupRepo = $capOrderPersonGroupRepo;
        $this->codelistRepo = $codelistRepo;
        $this->rancherHouseholdRepo = $rancherHouseholdRepo;
        $this->capLayerMapRepo = $capLayerMapRepo;
    }

    public function index()
    {
        return View::make($this->view_path . '.index');
    }

    public function create()
    {
        return View::make($this->view_path . '.add');
    }

    public function addRancherHousehold($id, Request $request)
    {
        $pasture_type = $request->query('pasture_type');
        $data['id'] = $id;
        $data['pasture_type'] = $pasture_type;
        $data['pasture_type_name'] = Codelist::find($pasture_type);

        return View::make($this->view_path . '.add_rancher_household', $data);
    }

    public function general()
    {
        return View::make($this->view_path . '.general');
    }
    public function edit($id)
    {
        $capacityOrder = $this->capacityOrder->find($id);
        $data['capacityOrder']=$capacityOrder;
        $data['id']=$id;
        $seasons = $this->codelistRepo->findByParentId(Config::get('codelists.codelist')['season']);
        $data['seasons'] = $seasons;

        return View ::make($this->view_path . '.tab', $data);
    }
    public function destroy($id)
    {
        $status = $this->capacityOrder->delete($id);
        return response()->json($status);
    }

    public function store(Request $request)
    {
        $input = $request->input();
        $success = false;
        $message = '';
        $validator = Validator::make($input, capacityOrderModel::rules());
        
        if ($validator->fails()) {
            $success = false;
            $message = 'Validation failed';
            return response()->json(['status' => $success, 'message' => 'Бүх талбарыг бөглөнө үү.', 'errors' => $errors]);
        } else {
            $capacityOrder = $this->capacityOrder->create($input);
            if ($capacityOrder) {
                $success = true;
                $message = 'Мэдээллийг амжилттай хадгаллаа';
            }
        }
        
        $returnResponse = array("status" => $success, "message"=> $message);
        return $returnResponse;
    }

    public function update(Request $request, $id)
    {
        $input = $request->input();
        $success = false;

        $validator = Validator::make($input, capacityOrderModel::rules());
        if($validator->fails()){
            $success = false;
        }else{
            $capacityOrder = $this->capacityOrder->update($id, $input);

            if($capacityOrder){
                $success = true;
            }
        }

        $returnResponse = array("status" => $success);
        return $returnResponse;
    }

    public function getListData(Request $request){
        return $this->capacityOrder->getDataTableList($request);
    }

    public function storeRancherHousehold(Request $request){
        $success = false;
        $message = '';
        $input = $request->input();
        $validator = Validator::make($input, CapacityOrderPersonGroup::rules());

        if($validator->fails()){
            return response()->json([
                'success' => false,
                'message' => 'Бүх талбарыг бөглөнө үү.',
                'errors' => $validator->errors()
            ]);
        }
        
        $rancherHousehold = $this->rancherHouseholdRepo->getFirstDataByBossPersonId($input['boss_id']);

        if ($rancherHousehold) {
            $person_group_id = $rancherHousehold->id;
            $orderPersonGroup = new CapacityOrderPersonGroup();
            $orderPersonGroup->order_layer_map_id = $input['capacity_layer_map_id'];
            $orderPersonGroup->person_group_id = $person_group_id;
            $orderPersonGroup->created_by = Auth::user()->id;
            $orderPersonGroup->save();

            if ($orderPersonGroup) {
                $new_geom_id = $this->capLayerMapRepo->getRancherLocationsOfCapacityLayerMap($input['capacity_layer_map_id'], $input['pasture_type'], 2024);

                $capacity_layer_map = CapacityLayerMap::find($input['capacity_layer_map_id']);
                $capacity_layer_map->geom_id = $new_geom_id[0]->layer_geom_id;
                $capacity_layer_map->save();
                $success = true;
                $message = 'Мэдээллийг амжилттай хадгаллаа';

                return response()->json([
                    'success' => $success,
                    'message' => $message
                ]);
            }
        } else {
            return response()->json([
                'success' => false,
                'message' => 'Регистрийн дугаар буруу байна.',
                'errors' => $validator->errors()
            ]);
        }
    }

    public function getRancherHouseholdInformation(Request $request){
        $input = $request->input();

        $order_layer_map_id = $input['id'];
        $data = $this->capOrderPersonGroupRepo->getHouseholdInfoByOrderLayerMapId($order_layer_map_id);
        return response()->json($data);    
    }

    public function getRancherHouseholdLocation(Request $request){
        $input = $request->input();
        $order_layer_map_id = $input['id'];
        $pasture_type = $input['pasture_type'];;

        $data = $this->capOrderPersonGroupRepo->getHouseholdLocationByOrderLayerMapIdAndPasturType($order_layer_map_id, $pasture_type);
        return response()->json($data);    
    }
}
