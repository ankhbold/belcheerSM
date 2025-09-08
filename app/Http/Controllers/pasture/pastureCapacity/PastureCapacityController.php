<?php

namespace App\Http\Controllers\pasture\pastureCapacity;

use Illuminate\Routing\Controller;
use \View as View;
use Config;
use \Validator as Validator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

use Illuminate\Support\Facades\DB;

//repo
use App\Repositories\pasture\CapacityLayerMapRepository as capacityLayerMapRepo;
use App\Repositories\pasture\pastureCapacity\PastureCapacityRepository as ps_capacity_repo;
use App\Repositories\baseLayers\BaseLayersRepository as baseLayersRepo;
use App\Repositories\pasture\pastureCapacity\pastureCapacityMap\PastureCapacityMapRepository as ps_capacity_biomass_val_repo;
use App\Repositories\systemSettings\codelist\CodelistRepository as codelistRepo;
use App\Repositories\pasture\capacityOrderPersonGroup\CapacityOrderPersonGroupRepository as cap_group_repo;

//model
use App\Models\pasture\CapacityLayerMap;
use App\Models\pasture\PastureCapacityBiomassValue;
use App\Models\pasture\PastureCapacity;
use App\Models\baseLayers\BaseLayers;
use App\Models\rancherHousehold\RancherHousehold;
use App\Models\rancherHousehold\HouseholdLocation;
use App\Models\pasture\CapacityOrderPersonGroup;


class PastureCapacityController extends Controller
{
    public $restful = true;
    protected $view_path;

    public function __construct(ps_capacity_repo $ps_capacity_repo, baseLayersRepo $baseLayersRepo, codelistRepo $codelistRepo, ps_capacity_biomass_val_repo $ps_capacity_biomass_val_repo, capacityLayerMapRepo $capacityLayerMapRepo, cap_group_repo $cap_group_repo)
    {
        $this->view_path = "capacity_order";
        $this->ps_capacity_repo = $ps_capacity_repo;
        $this->baseLayersRepo = $baseLayersRepo;
        $this->codelistRepo = $codelistRepo;
        $this->ps_capacity_biomass_val_repo = $ps_capacity_biomass_val_repo;
        $this->capacityLayerMapRepo = $capacityLayerMapRepo;
        $this->cap_group_repo = $cap_group_repo;
    }

    public function index()
    {
        return View::make($this->view_path . '.index');
    }

    public function calculate($id, Request $request)
    {
        $returnMessage = 'Амжилттай';
        $msgGroup = 'ff';
        $input = $request->input();
        $prev_tab_id = $input['prev_tab_id'];
        $geom_id = $input['geom_id'];
        $capacityLayerMap = CapacityLayerMap::find($id);

        if($capacityLayerMap->geom_id == null) {
            $group = $this->cap_group_repo->getGroupById($id);
            if($group == null) {
                $msgGroup = 'Захиалгын цэг нэмнэ үү.';
                return ['status' => false, 'msg' => $msgGroup ];
            }
            $rancherHousehold = RancherHousehold::find($group->person_group_id);
            
            $location = DB::select("select ppgl.layer_geom_id 
            from pasture.ps_person_group_location ppgl 
            where ppgl.person_group_id = $rancherHousehold->id and ppgl.pasture_type = $capacityLayerMap->pasture_type");
            
            $capacityLayerMap->geom_id = $location[0]->layer_geom_id;
            $capacityLayerMap->save();
        } else {
            $au_names = $this->baseLayersRepo->getAuNamesFromPoint($capacityLayerMap->geom_id);
            $ps_base_layer = BaseLayers::find($capacityLayerMap->geom_id);
            
            $geom_wkb = $ps_base_layer->geometry;
            $rancher_households_locations = $this->capacityLayerMapRepo->getRancherLocationsOfCapacityLayerMap($capacityLayerMap->id, $capacityLayerMap->pasture_type, 2024);
            $coordinates = $this->extractCoordinates($rancher_households_locations);

            // $pasture_map_names = $this->getPastureMapNames($rancher_households_locations);
            // $data['pasture_map_names'] = $pasture_map_names;
        }

        $zahialgiin_malchin_orh = CapacityOrderPersonGroup::where('order_layer_map_id', $id)->get();
        if ($zahialgiin_malchin_orh->isEmpty()) {
            $message = 'Малчин өрх нэмнэ үү.';
            return ['status' => false, 'msg' => $message];
        }

        $season = $capacityLayerMap->season->name;
        if ($season) {
            $data['season'] = $season;
        }

        $urgamaljliin_busluur_geom = $this->baseLayersRepo->getUrgamljliinBusluurByGeomId($capacityLayerMap->geom_id);
        if ($urgamaljliin_busluur_geom['status']) {
            $firstResult = $urgamaljliin_busluur_geom['data'][0];
            $layerCodeClassifyName = $firstResult->name;
            $data['urgamaljliin_busluur'] = $layerCodeClassifyName;
        } else {
        }

        $hasPastureCapacity = PastureCapacity::where('capacity_layer_map_id', $id)->first();

        if ($hasPastureCapacity) {
            $data['pasture_capacity'] = $hasPastureCapacity;

            $hasPastureCapacityMap = PastureCapacityBiomassValue::where('pasture_capacity_id', $hasPastureCapacity->id)->first();
            if ($hasPastureCapacityMap) {
                $data['test_value'] = $hasPastureCapacityMap->value;
            }
        } else {
            // $zahialgiin_malchin_orh = CapacityOrderPersonGroup::where('order_layer_map_id', $id)->get();
            // if ($zahialgiin_malchin_orh !== null) {

            // } else {
            //     $message = 'Захиалгын цэг эсвэл малчин өрх бүртгэнэ үү.';
            // }

        }
        
        $livestocks = $this->capacityLayerMapRepo->getOrderTotalLivestockCount($id);
        $methodTypes = $this->codelistRepo->findByParentId(Config::get('codelists.codelist')['method_biological_crop_of_pasture']);
        $total_livestock = $this->capacityLayerMapRepo->getOrderTotalLivestockCount($id);
        $horse = null; //53
        $cattle = null; //54
        $camel = null; //55
        $sheep = null; //56
        $goat = null; //57
        $initial_cnt = null;

        foreach ($total_livestock as $livestock) {
            switch ($livestock->live_stock_type) {
                case '53':
                    $horse = $livestock->total_livestock * 7;
                    $initial_cnt = $initial_cnt + $livestock->total_livestock;

                    break;
                case '54':
                    $cattle = $livestock->total_livestock * 6;
                    $initial_cnt = $initial_cnt + $livestock->total_livestock;

                    break;
                case '55':
                    $camel = $livestock->total_livestock * 5;
                    $initial_cnt = $initial_cnt + $livestock->total_livestock;

                    break;
                case '56':
                    $sheep = $livestock->total_livestock;
                    $initial_cnt = $initial_cnt + $livestock->total_livestock;

                    break;
                case '57':
                    $goat = $livestock->total_livestock * 0.9;
                    $initial_cnt = $initial_cnt + $livestock->total_livestock;

                    break;
            }
        }

        $total = $horse +$cattle + $camel +$sheep +$goat;

        $data['capacity_layer_map'] = $capacityLayerMap;
        $data['layer_map_id'] = $id;
        $data['methodTypes'] = $methodTypes;
        $data['prev_tab_id'] = $prev_tab_id;

        $data['livestocks'] = $livestocks;                
        $data['total_livestock'] = $total; 
        $data['general_livestock'] = $initial_cnt; 
        $data['coordinates'] = $coordinates; 
        $data['au_names'] = $au_names[0];         
        $data['msgGroup'] = $msgGroup;                

        return View::make($this->view_path . '.calculate_tab', $data);
    }

    public function extractCoordinates($rancher_households_locations)
    {
        $coordinates = [];

        foreach ($rancher_households_locations as $location) {
            $base_layer = $this->baseLayersRepo->getGeometryById($location->layer_geom_id);
            $geometry_json = $base_layer[0]->geometry;
    
            $geometry = json_decode($geometry_json, true);
    
            if (isset($geometry['type']) && $geometry['type'] === 'Point') {
                $coords = $geometry['coordinates'];
                $x = $coords[0];
                $y = $coords[1];
                $z = isset($coords[2]) ? $coords[2] : null;
    
                $coordinates[] = [
                    'layer_geom_id' => $location->layer_geom_id,
                    'x' => $x,
                    'y' => $y,
                    'z' => $z
                ];
            }
        }
    
        return $coordinates;
    }

    public function getPastureMapNames(Request $request)
    {
        $input = $request->input();
        $success = false;

        $rancher_households_locations = $this->capacityLayerMapRepo->getRancherLocationsOfCapacityLayerMap($input['layer_map_id'], $input['pasture_type'], 2024);
        $properties = [];

        foreach ($rancher_households_locations as $location) {
            $base_layer = $this->capacityLayerMapRepo->getPastureMapNameByGeomId($location->layer_geom_id);
            $result = $base_layer[0];
            if($result) {
                $success = true;
                $properties[] = ['name' => $result->name,
                            'index' =>$result->index];
            }
        }

        $returnResponse = [
            'status' => $success,
            'properties' => $properties,
        ];
        return $returnResponse;
    }

    public function getListData($id)
    {
        return $this->ps_capacity_repo->getDataTableList($id);
    }

    public function store(Request $request)
    {
        $input = $request->input();
        $layer_map_id = $input['layer_map_id'];

        $success = false;
        $rules = [
            'monitoring_date' => 'required|date',
            'method_type' => 'required|numeric',
        ];
        $validator = Validator::make($input, $rules);
        if ($validator->fails()) {
            $success = false;
            $errors = $validator->errors();
            return response()->json(['status' => $success, 'message' => 'Бүх талбарыг бөглөнө үү.', 'errors' => $errors]);
        } else {
            $capacityLayerMap = CapacityLayerMap::find($layer_map_id);
            $input['capacity_order_geom_id'] = $capacityLayerMap->geom_id;
            $capacity = $this->ps_capacity_repo->create($input);

            if ($capacity) {
                $success = true;
                $pasture_capacity_id = $capacity->id;
            }
        }

        $returnResponse = [
            'status' => $success,
            'pasture_capacity_id' => $pasture_capacity_id,
        ];
        return $returnResponse;
    }

    public function destroy($id)
    {
        $status = $this->ps_capacity_repo->delete($id);
        return response()->json($status);
    }

    public function storeTestValues(Request $request)
    {
        $input = $request->input();
        $success = false;

        $validator = Validator::make($input, PastureCapacityBiomassValue::rules());
        if ($validator->fails()) {
            $success = false;
        } else {
            $success = true;
            $pastureCapacityMap = $this->ps_capacity_biomass_val_repo->create($input);
        }

        $returnResponse = ['status' => $success];
        return $returnResponse;
    }

    public function calculatePastureCapacity($id)
    { 
        $success = false;

        if (!is_null($id) && $id != '') {
            $success = true;
            $ps = PastureCapacity::find($id);
            
            if ($ps) {
                $bodit_urgats = $this->ps_capacity_biomass_val_repo->calculateBoditUrgats($id);
                $success = true;
                if ($bodit_urgats) {
                    $belcheer_daats = $this->ps_capacity_biomass_val_repo->calculateBelcheerDaats($id);
                    if ($belcheer_daats) {
                        $success = true;
                    }
                } else {
                    $success = false;
                }
            } else {
                $success = false;
            }
        }

        $returnResponse = ['status' => $success, 'data' => $belcheer_daats];
        return $returnResponse;
    }

    public function calculatePastureCapacityForTotalLivestock($id)
    {
        $pastureCapacity = PastureCapacity::find($id);
        $total_livestock = $this->capacityLayerMapRepo->getOrderTotalLivestockCount($pastureCapacity->capacity_layer_map_id);
        $horse = null; //53
        $cattle = null; //54
        $camel = null; //55
        $sheep = null; //56
        $goat = null; //57


        foreach ($total_livestock as $livestock) {
            switch ($livestock->live_stock_type) {
                case '53':
                    $horse = $livestock->total_livestock * 5;
                    break;
                case '54':
                    $cattle = $livestock->total_livestock * 6;
                    break;
                case '55':
                    $camel = $livestock->total_livestock * 6;
                    break;
                case '56':
                    $sheep = $livestock->total_livestock;
                    break;
                case '57':
                    $goat = $livestock->total_livestock * 6;
                    break;
            }
        }

        $sum = $horse + $cattle + $camel + $sheep + $goat;
        $result = $pastureCapacity->capacity_sheep_unit * $pastureCapacity->area;

        $used_percent = $sheep * 100 / $result;
        $resource_percent = 100 - $used_percent;
        $formattedResource_percent = number_format($resource_percent, 1, '.', '');
        
        return [
            'result' => $result,
            'resource_percent' => $formattedResource_percent
        ];
    }

    public function calculatePastureCapacitySeasons($id)
    {
        $season_values = $this->ps_capacity_repo->getSeasonPastureCapacity($id);
        return $season_values;
    }

    public function saveAll(Request $request) {
        $success = true;
        $input = $request->input();
        $layer_map_id = $input['layer_map_id'];

        $ps_rules = [
            'monitoring_date' => 'required|date',
            'method_type' => 'required|numeric',
        ];
        $ps_validator = Validator::make($input, $ps_rules);
        if ($ps_validator->fails()) {
            $success = false;
            $errors = $ps_validator->errors();
            return response()->json(['status' => $success, 'message' => 'Бүх талбарыг бөглөнө үү.', 'errors' => $errors]);
        } else {
            $hasPS = PastureCapacity::where('capacity_layer_map_id', $layer_map_id)->first();
            if($hasPS) {
                $updatedPS = $this->ps_capacity_repo->update($hasPS->id, $input);

                if($updatedPS) {
                    $updateBiomass = $this->ps_capacity_biomass_val_repo->update($hasPS->id, $input);

                    if($updateBiomass) {
                        $success = true;
                        $returnResponse = [
                            'status' => $success,
                        ];

                        return $returnResponse;

                    }
                }
            } else {
                $capacityLayerMap = CapacityLayerMap::find($layer_map_id);
                $input['capacity_order_geom_id'] = $capacityLayerMap->geom_id;
                $capacity = $this->ps_capacity_repo->create($input);

                if ($capacity) {
                    $success = true;
                    $pasture_capacity_id = $capacity->id;
                    $input['pasture_capacity_id'] = $pasture_capacity_id;
                    //step2
                    $testValuesValidator = Validator::make($input, PastureCapacityBiomassValue::rules());
                    if ($testValuesValidator->fails()) {
                        $success = false;

                    } else {
                        $success = true;
                        $pastureCapacityMap = $this->ps_capacity_biomass_val_repo->create($input);

                        //STEP3
                        if($input['area']) {
                            $new_area = $this->ps_capacity_repo->saveArea($pasture_capacity_id, $input['area']);

                            if($new_area) {
                                $success = true;
                            }
                        }
                    }
                }
            }

            $returnResponse = [
                'status' => $success,
                'id' => $capacity->id,
            ];
        }
        
        return $returnResponse;
    }

    public function calculateAll($id) {
        $daats =  $this->calculatePastureCapacity($id);
    
        if ($daats['status']) {
            $ps_livestock = $this->calculatePastureCapacityForTotalLivestock($id);
            if($ps_livestock) {
                return $ps_livestock;
            }
        }
    }

}
