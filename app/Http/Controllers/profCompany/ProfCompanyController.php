<?php 

namespace App\Http\Controllers\profCompany;

//repo
use App\Repositories\profCompany\ProfCompanyRepository as profCompany;
use App\Repositories\profCompany\ProfStaffRepository as profStaff;
use App\Repositories\legalEntities\LegalEntitiesRepository as legalEntityRepo;
//Model
use App\Models\profCompany\ProfCompany as profCompanyModel;
use App\Models\profCompany\ProfStaff as ProfStaffModel;
use position\Position as Positions;
use App\Models\legal_entities\LegalEntities as LegalEntities;

//library
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Bus\DispatchesJobs;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Http\Request;
use \Response as Response;
use Illuminate\Routing\Controller as BaseController;
use \View as View;
use Illuminate\Support\Facades\Input as Input;
use \Validator as Validator;
use \Redirect as Redirect;
use \Session as Session;
use Config;
use guzzle\OtherGuzzleHelper as OtherGuzzleHelper;
use GuzzleHttp\Client;
use Symfony\Component\Debug\Exception;
use Symfony\Component\Debug\Exception\FatalThrowableError;
use \Carbon;
use guzzle\GuzzleHelper as GuzzleHelper;

class ProfCompanyController extends BaseController
{
    public $restful = true;
    protected $view_path;

    public function __construct(profCompany $profCompany,profStaff $profStaff, legalEntityRepo $legalEntityRepo)
    {
        $this->view_path = "prof_company";
        $this->profCompany = $profCompany;
        $this->profStaff = $profStaff;
        $this->legalEntityRepo = $legalEntityRepo;
    }

    public function index()
    {
        $au1 = 'asdasd';

        $data['profCompany'] = $au1;
        
        return View::make($this->view_path.'.index', $data);
    }

    public function general()
    {
        return View::make($this->view_path.'.general');
    }

    public function create()
    {
        return View::make($this->view_path.'.add');
    }

    public function show($id)
    {
        $profCompany = $this->profCompany->find($id);
        $data['view_path'] = $this->view_path;
        $data['profCompany'] = $profCompany;

        return View::make($this->view_path.'.detail', $data);
    }

    public function edit($id)
    {
        // dd($id);
        $profCompany = $this->profCompany->find($id);
        $legalEntities = $this->profCompany->findProfCompany($id);
        $legalEntities = $this->legalEntityRepo->legalEntitiesByProfCompanyId($legalEntities->prof_company_id);
        // dd($dd);
        $data['profCompany'] = $profCompany;
        // dd($profCompany);
        $data['legalEntities'] = $legalEntities;
 
        return View::make($this->view_path.'.edit', $data);
    }

    public function showTabGeneral($id)
    {
        $profCompany = $this->profCompany->find($id);
    
        $data['profCompany'] = $profCompany;

        return View::make($this->view_path.'.edit', $data);
    }

    public function store(Request $request)
    {
        $input = $request->input();
        $success = false;
    
        $validator = Validator::make($input, profCompanyModel::rules());
    
        if ($validator->fails()) {
            $success = false;
        } else {
            $profCompany = profCompanyModel::create($input);
            $success = true;
        }
    
        $returnResponse = ["status" => $success];
        return response()->json($returnResponse);
    }
    

    public function update($id, Request $request)
    {
        $input = $request->input();
        $rules = array(
        );
        
        $success = false;
        $validator = Validator::make($input, $rules);

        if ($validator->fails()) {
            $success = false;
        }
        else
        {
            $this->profCompany->update($id, $input);
            $success = true;
        }

        $returnResponse = array("status" => $success);

        return Response::json($returnResponse);
    }

    public function destroy($id)
    {
        $status = $this->profCompany->delete($id);

        return response()->json($status);
    }

    public function getListData(Request $request)
    {
        return $this->profCompany->getDatatableList($request);
    }

    public function checkprofCompanyHeating()
    {
        ini_set('max_execution_time', 0);
        ini_set('session.gc_maxlifetime', 0);
                $year = \Carbon\Carbon::now()->year;
                $month = 7;
                $profCompanys = $this->profCompany->profCompanys();

                foreach($profCompanys as $profCompany)
                {
                    try{
                        $client = new Client;
                        $response = $client->post('http://portal.dulaan.mn/api/meterq',
                            [
                                'form_params' =>
                                    [
                                        "tranYear" => $year,
                                        "tranMonth" => $month,
                                        'meterId' => $profCompany->ref_profCompany_id
                                    ]
                            ]
                        );

                        $body = json_decode((string)$response->getBody());

                        if(getType(@$body) == 'array'  && sizeof(@$body) > 0)
                        {
                            $profCompanyData = @$body[0];
                            $this->profCompany->addHeatValue($profCompany->id, $year, $month, @$profCompanyData);
                            var_dump('Success: '.$profCompany->ref_profCompany_id.' value: '.@$profCompanyData->q.' '.$year.'-'.$month);
                        }
                        else
                        {
                            var_dump('Error: '.$profCompany->ref_profCompany_id.' --------------------------------------------------------');
                        }
                    }
                    catch(\Illuminate\Database\QueryException $e){
                        var_dump('Error: '.$profCompany->ref_profCompany_id.' --------------------------------------------------------');
                    }
                }
    }

    public function getError()
    {
        $client = new Client;
        $response = $client->post('http://portal.dulaan.mn/api/meterq',
            [
                'form_params' =>
                    [
                        "tranYear" => 2022,
                        "tranMonth" => 7,
                        'meterId' => '80434470'
                    ]
            ]
        );

        $body = json_decode((string)$response->getBody());
    }

    public function getHeatValueById()
    {
        $input = Input::all();

        $id = $input['objectId'];

        $year = \Carbon\Carbon::now()->year;
        $month = \Carbon\Carbon::now()->subMonth()->month;
        $profCompany = $this->profCompany->find($id);

        $client = new Client;
        $response = $client->post('http://portal.dulaan.mn/api/meterq',
            [
                'form_params' =>
                    [
                        "tranYear" => $year,
                        "tranMonth" => $month,
                        'meterId' => $profCompany->ref_profCompany_id
                    ]
            ]
        );

        $body = json_decode((string)$response->getBody());

        if(sizeof(@$body) > 0 && getType(@$body) == 'array')
        {
            $profCompanyData = @$body[0];

            $this->profCompany->addHeatValue($id, $year, $month, @$profCompanyData);
        }

        $returnResponse = array("status" => true);

        return Response::json($returnResponse);    }
    public function checkService()
    {

        $headers = [
            'Content-Type' => 'application/json'
        ];

        $params = [
              "tranYear" => "2021",
              "tranMonth" => "12",
        ];
        $response = GuzzleHelper::callGuzzleHttp('POST', 'http://portal.dulaan.mn/api/meterq', $params, $headers, false);
    }


    public function  saveProfCompany(Request $request)
    {
        $input = $request->input();   
        $success = false;
    
        $validator = Validator::make($input, profCompanyModel::rules());
      
        if ($validator->fails()) {
            $success = false;
        }
        else
        {
            $profCompany = $this->profCompany->saveProfCompany($input);
            $success = true;
        }

        $returnResponse = array("status" => $success);
        return Response::json($returnResponse);
    }

    public function profCompanyEdit($id)
    {
        $profCompany = $this->profCompany->findProfCompany($id);
        $legalEntities = profCompanyModel::where('person_id2', $id)->first();

        $positionCodeList = $this->profCompany->positionCodeList();
        
        $data['positionCodeList'] = $positionCodeList; // Fix typo here, it should be $positionCodeList
        $data['profCompany'] = $profCompany;
        $data['legalEntities'] = $legalEntities;

        return view($this->view_path . '.edit', $data);
    }

    
  
}
