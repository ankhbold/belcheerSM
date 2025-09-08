<?php

namespace App\Repositories\systemSettings\user;

interface UserRepository
{

    public function all();

    public function find($id);
}
