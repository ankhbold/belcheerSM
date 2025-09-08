<?php namespace App\Http\Controllers\profCompany;

//repo
use App\Repositories\systemSettings\user\UserRepository as UserRepo;
use App\Repositories\profCompany\ProfStaffRepository as profStaff;
use App\Repositories\profCompany\ProfCompanyRepository as profCompany;
use App\Repositories\systemSettings\role_user\RoleUserRepository as role_user;
use App\Repositories\systemSettings\role\RoleRepository as role;
use App\Repositories\legalEntities\LegalEntitiesRepository;
use App\Repositories\systemSettings\codelist\CodelistRepository;
//Model
use App\Models\User as UserModel;
use App\Models\profCompany\ProfStaff as ProfStaffmodel;
use App\Models\legal_entities\LegalEntities as LegalEntities;
use App\Models\systemSettings\RoleUser as roleUserModel;
use App\Models\systemSettings\Role as roleModel;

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

class ProfStaffController extends BaseController
{
    public $restful = true;
    protected $view_path;


    public function __construct(profStaff $profStaff, profCompany $profCompany, UserRepo $user, role_user $role_user,LegalEntitiesRepository $legalEntities, CodelistRepository $codelistRepository)
    {
        $this->view_path = "prof_company";
        $this->profStaff = $profStaff;
        $this->profCompany = $profCompany;
        $this->legalEntities = $legalEntities;
        $this->user = $user;
        $this->role_user = $role_user;
        $this->codelistRepository = $codelistRepository;
    }

    public function index($id)
    {
        $profCompany = $this->profCompany->findProfCompany($id);
        $profStaff = $this->profStaff->profStaff1($id, 2521642);
        if(!is_null($profStaff)){
            $person = $profStaff->person->first_name;
            $PositionCodeList = $this->codelistRepository->findByParentId(1);
            $data['positionCodeList'] = $PositionCodeList;
        }else{
            $person = 'Захирал бүртгэгдээгүй байна!';
        }
        $profStaff = $this->profStaff->profStaff2($id);
        $legalEntities = $this->legalEntities->legalEntitiesByProfCompanyId($profCompany->prof_company_id);

        $PositionCodeList = $this->profCompany->positionCodeList();
        
        $data['positionCodeList'] = $PositionCodeList;
        $data['profCompany'] = $profCompany;
        $data['legalEntities'] = $legalEntities;
        $data['profStaff'] = $profStaff;
        $data['person'] = $person;

        // dd($data);
        return View::make($this->view_path.'.edit', $data);
    }

    public function create($id)
    {
        $PositionCodeList = $this->profCompany->positionCodeList();
        $roles = roleModel::all();
        $profCompany = $this->profCompany->findProfCompany($id);
        $data['profCompany'] = $profCompany;
        $data['positionCodeList'] = $PositionCodeList;
        $data['roles'] = $roles;
        
         
        return View::make($this->view_path.'.add', $data);
    }

    public function show($id)
    {
        $profStaff = $this->profStaff->find($id);
        $staff_info = $staff_info = LegalEntities::where('person_id', $profStaff->employee_id)->select('*')->first();
        $user = UserModel::where('person_id', $profStaff->employee_id)->select('*')->first();
        $PositionCodeList = $this->profCompany->positionCodeList();

        $roles = roleModel::all();

        $data['user'] = $user;
        $data['staff_info'] = $staff_info;
        $data['positionCodeList'] = $PositionCodeList;
        $data['view_path'] = $this->view_path;
        $data['profStaff'] = $profStaff;
        $data['roles'] = $roles;

        return View::make($this->view_path.'.edit_prof_staff', $data);
    }

    public function edit($id)
    {
        $profStaff = $this->profStaff->find($id);

        $data['profStaff'] = $profStaff;

        return View::make($this->view_path.'.edit_prof_staff', $data);
    }

    public function store(Request $request)
    {
        $input = $request->input();
        $length =  \Str::length($input['password']);
        $checkUsername = UserModel::where('username', $input['username'])->get();
        if(\Str::length($checkUsername) == 2){
            $success = false;
            if($length >= 6){
                $validatorUser = Validator::make($input, UserModel::rules());
                if ($validator->fails() && $validatorUser->fails()) {
                    $success = false;
                }
                else
                {
                    $profStaff = $this->profStaff->create($input);
                    $profStaffUser = $this->user->create($input);
    
                    if($profStaff && $profStaffUser)
                    {
                        $success = true;
                    }
                }
            }
            else{
                $success = false;
            }
        }
        else{
            $success = 'Нэвтрэх нэр давхацсан!';
        }
        $returnResponse = array("status" => $success);
        return Response::json($returnResponse);
    }

    public function update(Request $request, $id)
    {
        $input = $request->input();
        $rules = array();
        $success = false;
        $validator = Validator::make($input, $rules);

        if ($validator->fails()) {
            $success = false;
        }
        else
        {
            $this->profStaff->update($id, $input);
            $success = true;
        }

        $returnResponse = array("status" => $success);

        return Response::json($returnResponse);
    }

    public function destroy($id, $person_id)
    {
     
        $status = $this->profStaff->delete($id, $person_id);
        $status = $this->user->delete($person_id);
        return response()->json($status);
    }

    public function getListData(Request $request)
    {

        return $this->profStaff->getDatatableList($request);
    }

    public function checkprofStaffHeating()
    {
        ini_set('max_execution_time', 0);
        ini_set('session.gc_maxlifetime', 0);
                $year = \Carbon\Carbon::now()->year;
                $month = 7;
                $profStaffs = $this->profStaff->profStaffs();

                foreach($profStaffs as $profStaff)
                {
                    try{
                        $client = new Client;
                        $response = $client->post('http://portal.dulaan.mn/api/meterq',
                            [
                                'form_params' =>
                                    [
                                        "tranYear" => $year,
                                        "tranMonth" => $month,
                                        'meterId' => $profStaff->ref_profStaff_id
                                    ]
                            ]
                        );

                        $body = json_decode((string)$response->getBody());

                        if(getType(@$body) == 'array'  && sizeof(@$body) > 0)
                        {
                            $profStaffData = @$body[0];
                            $this->profStaff->addHeatValue($profStaff->id, $year, $month, @$profStaffData);
                            var_dump('Success: '.$profStaff->ref_profStaff_id.' value: '.@$profStaffData->q.' '.$year.'-'.$month);
                        }
                        else
                        {
                            var_dump('Error: '.$profStaff->ref_profStaff_id.' --------------------------------------------------------');
                        }
                    }
                    catch(\Illuminate\Database\QueryException $e){
                        var_dump('Error: '.$profStaff->ref_profStaff_id.' --------------------------------------------------------');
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
        $profStaff = $this->profStaff->find($id);

        $client = new Client;
        $response = $client->post('http://portal.dulaan.mn/api/meterq',
            [
                'form_params' =>
                    [
                        "tranYear" => $year,
                        "tranMonth" => $month,
                        'meterId' => $profStaff->ref_profStaff_id
                    ]
            ]
        );

        $body = json_decode((string)$response->getBody());

        if(sizeof(@$body) > 0 && getType(@$body) == 'array')
        {
            $profStaffData = @$body[0];

            $this->profStaff->addHeatValue($id, $year, $month, @$profStaffData);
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



    public function profStaffEdit($id)
    {
        $profStaff = $this->profStaff->findProfStaff($id);
        $legalEntities = $this->profStaff->find($id);
        $data['profStaff'] = $profStaff;
        $data['legalEntities'] = $legalEntities;
        
        return View::make($this->view_path.'.edit', $data);
    }

    public function profStore($input)
    {
        $input = input::all();

        $success = false;

        $validator = Validator::make($input, profStaffModel::rules());
        if ($validator->fails()) {
            $success = false;
        }
        else
        {
            $profStaff = $this->profStaff->create($input);

            if($profStaff)
            {
                $success = true;
            }
        }

        $returnResponse = array("status" => $success);

        return Response::json($returnResponse);
    }

    public function addSub(Request $request){
        
        $input = $request->input();
        $staff_user_info = null;
        $person_id = $input['person_id'];
        if($input['person_id'] != null){
            $staff_info = LegalEntities::where('person_id', $person_id)->select('*')->first();
            $roles = $this->profStaff->roles();
            
            
            $staff_user_count = \DB::select("select count(*) as count from system_main.sm_user su 
            where su.person_id = $person_id");
            if($staff_user_count[0]->count != 0)
            {
                $staff_user_info = UserModel::where('person_id', $person_id)->select('*')->first();
            }            
            $data['roles'] = $roles;

            $data['staff_info'] = $staff_info;
            $data['staff_user_info'] = $staff_user_info;
            
            return View::make($this->view_path.'.add_prof_staff_sub', $data);
        }
        else{
            return View::make($this->view_path.'.add_prof_staff_sub_error');
        }
        
    }
    public function saveProfStaff(Request $request)
    {
        $success = false;
        $msg = '';
        $input = $request->input();
        $employee_id = $input['person_id'];
        $staff_user_count = $staff_user_count = \DB::select("select count(*) as count from system_main.sm_user su 
		where su.person_id = $employee_id");
        if($staff_user_count[0]->count != 0)
        {
            $profStaff = $this->profStaff->create($input);
        }else{
            $length =  \Str::length($input['password']);
          
            $checkUsername = UserModel::where('username', $input['username'])->get();
        
            if(\Str::length($checkUsername) == 2){
                $success = false;
               
                if($length >= 6){
                    $validator = Validator::make($input, profStaffModel::rules());
                    $validatorUser = Validator::make($input, UserModel::rules());
                    if ($validator->fails() && $validatorUser->fails()) {
                        $success = false;
                    }
                    else
                    {
                        $profStaff = $this->profStaff->create($input);
                        $profStaffUser = $this->user->create($input);
                      
                        if($profStaff && $profStaffUser)
                        {
                            $success = true;
                        }
                    }
                }
                else{
                    $success = false;
                }
            }
            else{
                $success = false;
                $msg = 'Нэвтрэх нэр давхацсан!';
            }
        }

        $returnResponse = array("status" => $success);
        return Response::json($returnResponse);
    }
}
