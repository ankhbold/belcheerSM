<?php

namespace App\Http\Controllers\legalEntities;

//repo
use App\Repositories\legalEntities\LegalEntitiesRepository as legalEntities;
use App\Repositories\systemSettings\codelist\CodelistRepository as codelistRepo;
use App\Repositories\auLevels\AuLevelsRepository as auLevelRepo;

//Model
use App\Models\legal_entities\LegalEntities as legalEntitiesModel;

use Illuminate\Http\Request;
use \Response as Response;
use Illuminate\Routing\Controller as BaseController;
use \View as View;
use Illuminate\Support\Facades\Input as Input;
use \Validator as Validator;
use Config;

class LegalEntitiesController extends BaseController
{
    public $restful = true;
    protected $view_path;

    public function __construct(legalEntities $legalEntities, codelistRepo $codelistRepo, auLevelRepo $auLevelRepo)
    {
        $this->view_path = "legal_entities";
        $this->legalEntities = $legalEntities;
        $this->codelistRepo = $codelistRepo;
        $this->auLevelRepo = $auLevelRepo;
    }

    public function index()
    {
        $legalEntities_person = $this->codelistRepo->findByParentId(Config::get('codelists.codelist')['legal_entities_person']);
        $data['legalEntities_person'] = $legalEntities_person;
        return View::make($this->view_path . '.index', $data);
    }

    public function create()
    {
        $aulevel1 = $this->auLevelRepo->getAimagNiislel();

        $countries = $this->codelistRepo->getCountries();
        $banks = $this->codelistRepo->getBanks();

        $legalEntitiesType = $this->codelistRepo->findByParentId(Config::get('codelists.codelist')['legal_entities_person']);
        $person = $this->codelistRepo->getLegalEntityPersonTypes();
        $company = $this->codelistRepo->getLegalEntityCompanyTypes();

        $data['personTypes'] = $person;
        $data['companyTypes'] = $company;
        $month = date('m');
        $day = date('d');
        $year = date('Y');
        $today = $year . '-' . $month . '-' . $day;

        $data['today'] = $today;
        $data['legalEntitiesType'] = $legalEntitiesType;
        $data['aulevel1'] = $aulevel1;

        $data['countries'] = $countries;
        $data['banks'] = $banks;
        return View::make($this->view_path . '.add', $data);
    }
    public function create_company($input)
    {
        $person = $this->codelistRepo->findByParentId(Config::get('codelists.codelist')['legal_entities_person']);
        $data['person'] = $person;
        $legalEntities = new LegalEntities;
        $legalEntities->middle_name = @$input['middle_name'];
        $legalEntities->company_register = @$input['company_register'];
        $legalEntities->is_active = true;
        $legalEntities->parent_id = Config::get('codelists.codelist')['aimag_city'];
        $legalEntities->save();
        return $legalEntities;
    }

    public function show($id)
    {
        $legalEntities = $this->legalEntities->find($id);
        $data['view_path'] = $this->view_path;
        $data['legalEntities'] = $legalEntities;
        return View::make($this->view_path . '.detail', $data);
    }

    public function edit($id)
    {
        $legalEntities = $this->legalEntities->find($id);
        if (!$legalEntities) {
            return response()->json(['error' => 'Legal entity not found'], 404);
        }
        $aulevel1 = $this->auLevelRepo->getAimagNiislel();
        $aulevel2 = $this->auLevelRepo->getSumDuureg();
        $aulevel3 = $this->auLevelRepo->getBagKhoroo();

        $countries = $this->codelistRepo->getCountries();
        $banks = $this->codelistRepo->getBanks();

        if ($legalEntities->type >= 2702 && $legalEntities->type <= 2704) {
            $entity_type = 2;
        } else {
            $entity_type = 1;
        }

        $person = $this->codelistRepo->getLegalEntityPersonTypes();
        $company = $this->codelistRepo->getLegalEntityCompanyTypes();

        $data['personTypes'] = $person;
        $data['companyTypes'] = $company;
        $data['legalEntities'] = $legalEntities;
        $data['aulevel1'] = $aulevel1;
        $data['aulevel2'] = $aulevel2;
        $data['aulevel3'] = $aulevel3;
        $data['countries'] = $countries;
        $data['banks'] = $banks;
        $data['entity_type'] = $entity_type;

        return View::make($this->view_path . '.edit', $data);
    }


    public function editStore($id)
    {
        $input = Input::all();
        $legalEntities = $this->legalEntities->find($id);
        $data['legalEntities'] = $legalEntities;
        return View::make($this->view_path . '.edit', $data);
    }

    public function store(Request $request)
    {
        $input = $request->input();
        $success = false;
        $validator = Validator::make($input, legalEntitiesModel::rules());

        if ($validator->fails()) {
            $success = false;
        } else {
            $success = true;
            $legalEntities = $this->legalEntities->create($input);

            if ($legalEntities) {
                $success = true;
            }
        }
        $returnResponse = array("status" => $success);
        return Response::json($returnResponse);
    }

    public function update(Request $request, $id)
    {

        $input = $request->all();
        $legalEntity = $this->legalEntities->find($id);

        if (!$legalEntity) {
            return response()->json(['error' => 'Entity not found!'], 404);
        }

        $validator = Validator::make($input, legalEntitiesModel::rules());
        $success = false;
        if ($validator->fails()) {
            $success = false;
        } else {
            $this->legalEntities->update($id, $input);
            $success = true;
        }

        $returnResponse = array("status" => $success);

        return Response::json($returnResponse);
    }

    public function destroy($id)
    {
        $status = $this->legalEntities->delete($id);
        return response()->json($status);
    }

    public function getListData(Request $request)
    {
        return $this->legalEntities->getDatatableList($request);
    }

    public function legalEntitiesEdit($id)
    {
        $legalEntitiesEdit = $this->legalEntities->find($id);
        $data['legalEntitiesEdit'] = $legalEntitiesEdit;
        return View::make($this->view_path . '.edit', $data);
    }

    public function searchByRegister(Request $request)
    {
        $input = $request->input();
        return json_encode($this->legalEntities->personSearch($input));
    }

    public function auLevels2(Request $request)
    {
        $input = $request->input();
        $adminField2 = $this->auLevelRepo->getSumDuureg();

        $data['adminField2'] = $adminField2;
        return View::make($this->view_path . '.level2', $data);
    }
    public function auLevels3(Request $request)
    {
        $input = $request->input();
        $adminField3 = $this->auLevelRepo->getBagKhoroo();

        $data['adminField3'] = $adminField3;
        return View::make($this->view_path . '.level3', $data);
    }
}
