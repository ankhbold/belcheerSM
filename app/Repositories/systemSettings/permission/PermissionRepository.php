<?php

namespace App\Repositories\systemSettings\permission;

interface PermissionRepository
{

    public function all();

    public function find($id);
}
