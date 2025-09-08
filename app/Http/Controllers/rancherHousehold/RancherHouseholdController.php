<?php

namespace App\Http\Controllers\rancherHousehold;

//models
use App\Models\Aulevels;
use App\Models\rancherHousehold\RancherHousehold as rancherHouseholdModel;
use App\Models\rancherHousehold\HouseholdMember;
use App\Models\legal_entities\LegalEntities;
use App\Models\rancherHousehold\Livestock;
use App\Models\rancherHousehold\HouseholdLocation;
use App\Models\settings\LayerCodeClassify;
use App\Models\baseLayers\BaseLayers;
use App\Models\pasture\CapacityOrderPersonGroup;

//repo
use App\Models\rancherHousehold\RancherHousehold;
use App\Repositories\rancherHousehold\RancherHouseholdRepository as rancherHouseholdRepo;
use App\Repositories\rancherHousehold\householdMember\HouseholdMemberRepository as memberRepo;
use App\Repositories\rancherHousehold\householdLocation\HouseholdLocationRepository as locationRepo;
use App\Repositories\baseLayers\BaseLayersRepository as baseLayersRepo;
use App\Repositories\systemSettings\codelist\CodelistRepository as codelistRepo;
use App\Repositories\pasture\capacityOrderPersonGroup\CapacityOrderPersonGroupRepository as capaOrderPersonRepo;
use App\Repositories\legalEntities\LegalEntitiesRepository as legalEntitiesRepo;
use App\Repositories\rancherHousehold\livestock\LivestockRepository as livestockRepo;

use \View as View;
use Config;
use DB;
use Illuminate\Routing\Controller;
use \Validator as Validator;
use Illuminate\Http\Request;


class RancherHouseholdController extends Controller
{
    public $restful = true;
    protected $view_path;

    public function __construct(rancherHouseholdRepo $rancherHouseholdRepo, memberRepo $memberRepo, locationRepo $locationRepo, baseLayersRepo $baseLayersRepo, capaOrderPersonRepo $capaOrderPersonRepo, codelistRepo $codelistRepo, legalEntitiesRepo $legalEntitiesRepo, livestockRepo $livestockRepo)
    {
        $this->view_path = "rancher_household";
        $this->rancherHouseholdRepo = $rancherHouseholdRepo;
        $this->memberRepo = $memberRepo;
        $this->locationRepo = $locationRepo;
        $this->baseLayersRepo = $baseLayersRepo;
        $this->codelistRepo = $codelistRepo;
        $this->capaOrderPersonRepo = $capaOrderPersonRepo;
        $this->legalEntitiesRepo = $legalEntitiesRepo;
        $this->livestockRepo = $livestockRepo;
    }

    public function index()
    {
        return View::make($this->view_path . '.index');
    }

    public function create()
    {
        $member_roles = $this->codelistRepo->findByParentId(Config::get('codelists.codelist')['rancher_household']);
        return View::make($this->view_path . '.add', ['member_roles' => $member_roles]);
    }

    public function general()
    {
        return View::make($this->view_path . '.general');
    }

    public function destroy($id)
    {
        $locations = $this->locationRepo->getLocationByPersonGroupId($id);
        $rancher_household = rancherHouseholdModel::find($id);
        $capacity_order_person_groups = $this->capaOrderPersonRepo->getDataByPersonGroupId($rancher_household->id);
    
        $statusLocation = false;
        $statusBaseLayer = false; 
        $statusCapaOrderPersonGroup = false; 
    
        if ($locations->isEmpty()) {
            $statusLocation = true;
            $statusBaseLayer = true; 
        } else {
            foreach($locations as $location){
                $loc_id = $location->layer_geom_id;
                $locStatus = $location->delete();
                if ($loc_id !== null) {
                    $tempStatus = $this->baseLayersRepo->delete($loc_id);
                    if ($tempStatus) {
                        $statusBaseLayer = true; 
                    }
                }

                if ($locStatus) {
                    $statusLocation = true; 
                }
            }
        }

        if($capacity_order_person_groups->isEmpty()) {
            $statusCapaOrderPersonGroup = true;
        } else {
            foreach($capacity_order_person_groups as $group){
                $group->delete();
                $statusCapaOrderPersonGroup = true;
            }
        }
        
        $status = $this->rancherHouseholdRepo->delete($id);
    
        if ($status && $statusLocation && $statusBaseLayer){
            return response()->json($status);        
        } else if(!$statusLocation) {
            return response()->json(['error' => 'Location deletion failed.'], 500);
        } else if(!$statusLocation) {
            return response()->json(['error' => 'Baselayer deletion failed'], 500);
        } else if(!$status) {
            return response()->json(['error' => 'Rancher household deletion failed'], 500);
        } else if(!$statusCapaOrderPersonGroup) {
            return response()->json(['error' => 'Person group deletion failed'], 500);
        }
    }

    public function store(Request $request)
    {
        $input = $request->input();
        $success = false;
        $message = '';

        $validator = Validator::make($input, rancherHouseholdModel::rules());
        $rancherHousehold = $this->rancherHouseholdRepo->getFirstDataByBossPersonId($input['rancher_person_id']);
        
            if ($validator->fails()) {
                $success = false;
                $message = 'Validation failed';
            } else {
                $rancherHouseholdRepo = $this->rancherHouseholdRepo->create($input);
                if ($rancherHouseholdRepo) {
                    $success = true;
                    $message = 'Мэдээллийг амжилттай хадгаллаа';
                }
            }
        

        $returnResponse = array("status" => $success, "message" => $message);
        return $returnResponse;
    }

    public function update(Request $request, $id)
    {
        $input = $request->input();
        $success = false;

        $validator = Validator::make($input, rancherHouseholdModel::rules());
        if ($validator->fails()) {
            $success = false;
        } else {
            $permission = $this->permission->update($id, $input);

            if ($permission) {
                $success = true;
            }
        }
        $returnResponse = array("status" => $success);
        return $returnResponse;
    }

    public function getListData(Request $request)
    {
        return $this->rancherHouseholdRepo->getDataTableList($request);
    }

    public function search(Request $request)
    {
        $query = $request->get('query');
        $results = $this->legalEntitiesRepo->searchByRegister($query);

        return response()->json($results);
    }

    public function searchBoss(Request $request)
    {
        $query = $request->get('query');
        $pastureType = $request->get('pasture_type');
        $id = $request->get('id');
        //dd($query);
        $results = $this->rancherHouseholdRepo->getRancherHouseholdBossByRegisterAndSeason($query, $pastureType);

        $message1= "Таны бэлчээрийн байршил бүртгэгдээгүй байна.";
        $message2= "Тухайн улиралд малчин өрх олдсонгүй.";

        if (!empty($results)) {
            $firstResult = $results[0];
            if (is_null($firstResult->layer_geom_id)) {
                $response = array(
                    'success' => false,
                    'message' => $message1,
                    'data' => $results
                );
            } else {
                $response = array(
                    'success' => true,
                    'message' => 'Results found',
                    'data' => $results
                );
            } 
        } else {
                $response = array(
                    'success' => false,
                    'message' => $message2,
                    'data' => []
                );
        }
        return response()->json($response);
    }

    public function editDetails($id)
    {
        $rancher = $this->rancherHouseholdRepo->find($id);        
        $rancherRole = $this->memberRepo->getFirstHouseholdMemberByMemberPersonId($rancher->boss_person_id);
        
        $members = $this->memberRepo->getHouseholdMemberByPersonGroupId($id);

        $member_roles = $this->codelistRepo->findByParentId(Config::get('codelists.codelist')['rancher_household']);
        $seasons = $this->codelistRepo->findByParentId(Config::get('codelists.codelist')['season']);

        $last_livestock = $this->livestockRepo->getFirstLivestockByPersonGroupId($id);
        $livestock_years = $this->livestockRepo->getYearsByPersonGroupId($id);
        
        if ($last_livestock !== null) {
            $data['last_livestock_year'] = $last_livestock->current_year;
        }else {
            $data['last_livestock_year'] = date("Y");
        }
        $data['rancher'] = $rancher;
        $data['rancherRole'] = $rancherRole;
        $data['members'] = $members;
        $data['member_roles'] = $member_roles;
        $data['seasons'] = $seasons;
        $data['livestock_years'] = $livestock_years;

        return View::make($this->view_path . '.tab', $data);
    }

    public function getSeasonListData(Request $request){
        $input = $request->input();
        $id = @$input['id'];
        return $this->rancherHouseholdRepo->getSeasonDatatableList($id);
    }

    public function getLivestockListData(Request $request){        
        return $this->rancherHouseholdRepo->getLivestockDatatableList($request);
    }

    public function storeMember(Request $request)
    {
        $input = $request->input();
        $success = false;
        $newMember = null;

        $validator = Validator::make($input, rancherHouseholdModel::memberRules());
        if ($validator->fails()) {
            $success = false;
            $errors = $validator->errors();
            return response()->json(['status' => $success, 'errors' => $errors]);
        } else {
            $memberRepo = $this->memberRepo->create($input);

            if ($memberRepo) {
                $success = true;
                $newMember = $memberRepo;
            }
        }

        $first_name = $memberRepo->getName->first_name;
        
        $returnResponse = [
            "status" => $success,
            "member" => $newMember,
            "firstname" => $first_name
        ];
        return $returnResponse;
    }

    public function storeLocation(Request $request)
    {
        $returnMessage = 'Амжилттай';
        $input = $request->input();

        $layerCodeClassify = LayerCodeClassify::find(Config::get('codelists.layer_code_classify')['rancher_household_location']);
        $input['layer_code_classify_id'] = Config::get('codelists.layer_code_classify')['rancher_household_location'];
        $input['layer_type_id'] = Config::get('codelists.layer_type')['rancher_household_layer_type'];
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
            $baseLayer = $this->baseLayersRepo->create($input);
            $data = $baseLayer->getData();

            if (isset($data->data->baseLayer->id)) {
                $input['layer_geom_id'] = $data->data->baseLayer->id;
                $location = $this->locationRepo->addLocationPoint($input);
            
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

    public function deleteMember($id)
    {
        $status = $this->memberRepo->delete($id);
        return response()->json($status);
    }

    public function storeSeason(Request $request){
        $input = $request->input();
        $success = false;

        $validator = Validator::make($input, HouseholdLocation::rules());
        if ($validator->fails()) {
            $success = false;
            $errors = $validator->errors();
            return response()->json(['status' => $success, 'errors' => $errors]);
        } else {
            $locationRepo = $this->locationRepo->create($input);

            if ($locationRepo) {
                $success = true;
                $newLocation = $locationRepo;
            }
        }
        $returnResponse = [
            "status" => $success,
        ];
        return $returnResponse;

    }

    public function updateBoss($id, Request $request)
    {
        $input = $request->input();
        $newBoss = $this->memberRepo->getFirstHouseholdMemberByMemberPersonId(@$input['boss_person_id']);
        $newBossName = LegalEntities::find(@$input['boss_person_id']);

        $boss = rancherHouseholdModel::find($id);
        $oldBossId = $boss->boss_person_id;

        $oldBoss = $this->memberRepo->getFirstHouseholdMemberByMemberPersonId($oldBossId);

        $oldBoss->person_group_id = $newBoss->person_group_id;
        $oldBoss->save();

        $boss->boss_person_id = @$input['boss_person_id'];
        $boss->group_name = $newBossName->first_name;
        $boss->save();

        $newBoss->person_group_id = null;
        $newBoss->save();
    }

    public function editLivestock($id, $year)
    {
        $livestocks = $this->livestockRepo->getLivestockByIdAndYear($id, $year);
        $horse = 0;
        $cattle = 0;
        $camel = 0;
        $sheep = 0;
        $goat = 0;

        foreach ($livestocks as $livestock) {
            if ($livestock->live_stock_type == 53) {
                $horse = $livestock->current_value;
            } else if ($livestock->live_stock_type == 54) {
                $cattle = $livestock->current_value;
            } else if ($livestock->live_stock_type == 55) {
                $camel = $livestock->current_value;
            } else if ($livestock->live_stock_type == 56) {
                $sheep = $livestock->current_value;
            } else if ($livestock->live_stock_type == 57) {
                $goat = $livestock->current_value;
            }
        }

        $data['horse'] = $horse;
        $data['cattle'] = $cattle;
        $data['camel'] = $camel;
        $data['sheep'] = $sheep;
        $data['goat'] = $goat;

        return View::make($this->view_path . '.update_livestock', $data);
    }

    public function updateLivestock($id, Request $request)
    {
        $input = $request->all();

        $stockTypes = [
            '53' => 'livestock_horse',
            '54' => 'livestock_cattle',
            '55' => 'livestock_camel',
            '56' => 'livestock_sheep',
            '57' => 'livestock_goat',
        ];  
        foreach ($stockTypes as $type => $fieldName) {
            if (isset($input[$fieldName])) {
                $currentYear = $input['livestockYear'];   
                $this->livestockRepo->livestockUpdateOrCreate($type, $id, $currentYear, $input[$fieldName]);
                
            }
        }
    }

    public function deleteSeason($id){
        $status = $this->locationRepo->delete($id);
        return response()->json($status);
    }
}
