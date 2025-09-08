<?php

namespace App\Repositories\systemSettings\role_permission;

interface RolePermissionRepository
{

    public function all();

    public function find($id);
}
