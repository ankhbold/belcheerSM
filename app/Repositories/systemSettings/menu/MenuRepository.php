<?php

namespace App\Repositories\systemSettings\menu;

interface MenuRepository
{

    public function all();

    public function find($id);
}
