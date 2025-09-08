<?php

namespace App\Http\Controllers\login;

use Illuminate\Support\Facades\DB;
use App\Repositories\systemSettings\user\UserRepository as User;
use App\Models\systemSettings\User as UserModel;

use Illuminate\Http\Request;
use \Response as Response;
use Illuminate\Routing\Controller as BaseController;
use \View as View;
use \Redirect as Redirect;
use \Session as Session;
use \Validator as Validator;
use Config;
use Illuminate\Support\Facades\Auth;

class LoginController extends BaseController
{
    public $restful = true;
    protected $view_path;

    public function __construct(User $user)
    {
        $this->view_path = "login";
        $this->user = $user;
    }

    public function index()
    {
        return View::make('/home');
    }

    public function login(Request $request)
    {
        $input = $request->all();

        if (Auth::user()) {
            Auth::logout();
            Session::flush();
        }
        $validated = $request->validate([
            'username' => 'required',
            'password' => 'required',
        ]);

        $remember = false;

        if (array_key_exists('remember', $input)) {
            $remember = true;
        }
        $foundUser = $this->user->findByUsernamePassword($validated['username'], $validated['password']);
        if ($foundUser != null) {
            session(['user' => $foundUser]);
            // dd(session('user')['id']);
            Auth::login($foundUser);
            return redirect('/');
        } else {
            $data['error'] = 'Хэрэглэгчийн нэр эсвэл нууц үг буруу байна.';

            return view('home_sign.login', $data);
        }

    }

    public function register(Request $request)
    {
        $input = $request->input();
        // dd($input);
        $success = false;
        $validator = Validator::make($input, UserModel::rules());

        if ($validator->fails()) {
            $success = false;
        } else {
            $thisUser = $this->user->create($input);

            if ($thisUser) {
                $success = true;
            }
        }

        $returnResponse = array("status" => $success);

        return Response::json($returnResponse);
    }

    public function logout()
    {
        Auth::logout();
        Session::flush();
        session(['user' => null]);

        return Redirect::to('/');
    }
}