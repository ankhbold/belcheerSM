<?php

namespace App\Http\Controllers\login;

use App\Http\Controllers\Controller;
use App\Models\systemSettings\RoleUser;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use Illuminate\Routing\Controller as BaseController;
use \Validator as Validator;

class SignupController extends BaseController
{
    public function signup(Request $request)
    {
        $input = $request->input();
        $success = false;
        $returnResponse = null;

        $validator = Validator::make($input, User::rules());
        if ($validator->fails()) {
            $success = false;
        } else{
            $user = new User;
            $user->lastname = $input['lastname'];
            $user->firstname = $input['firstname'];
            $user->register = $input['register'];
            $user->phone = $input['phone'];
            $user->email = $input['mail']  ?? null;
            $user->username = $input['username'];
            $user->password = md5(@$input['password']);
            $user->password_confirm = bcrypt(@$input['password_confirm']);
    
            $user->save();

            $role_user = new RoleUser();
            $role_user->user_id = $user->id;
            $role_user->role_id = 4;
            $role_user->save();

        }
       
        return redirect('/')->with('success', 'Бүртгэл амжилттай хийгдлээ!');
    }
}