<?php namespace App\Repositories\systemSettings\codelist;

interface CodelistRepository {

    public function all();
    
    public function find($id);
}