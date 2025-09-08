<?php

namespace App\Http\Controllers\systemSettings;

use Illuminate\Routing\Controller;
use \View as View;
use \Validator as Validator;
use Illuminate\Http\Request;
use App\Repositories\systemSettings\user\UserRepository as user;
use App\Models\systemSettings\User as UserModel;

class UserController extends Controller
{
    public $restful = true;
    protected $view_path;
    public function __construct(user $user)
    {
        $this->view_path = "systemSettings.user";
        $this->user = $user;
    }

    public function index()
    {
        return View::make($this->view_path . '.index');
    }

    public function create()
    {
        return View::make($this->view_path . '.add');
    }

    public function edit($id)
    {
        $user = $this->user->find($id);
        $data['user'] = $user;
        return View::make($this->view_path . '.edit', $data);
    }
    public function destroy($id)
    {
        $status = $this->user->delete($id);
        return response()->json($status);
    }
    public function store(Request $request)
    {
        $input = $request->input();
        $success = false;
        $validator = Validator::make($input, UserModel::rules());
        if ($validator->fails()) {
            $success = false;
        } else {
            $user = $this->user->create($input);

            if ($user) {
                $success = true;
            }
        }
        $returnResponse = array("status" => $success);
        return $returnResponse;
    }
    public function update(Request $request, $id)
    {
        $input = $request->input();
        $success = false;
        $validator = Validator::make($input, UserModel::rules());
        if ($validator->fails()) {
            $success = false;
        } else {
            $user = $this->user->update($id, $input);
            if ($user) {
                $success = true;
            }
        }
        $returnResponse = array("status" => $success);
        return $returnResponse;
    }
    public function getListData(Request $request)
    {
        return $this->user->getDataTableList($request);
    }
}
