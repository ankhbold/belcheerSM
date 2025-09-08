<?php namespace App\Repositories\systemSettings\api;

interface ApiRepository {

    public function all();
    
    public function find($id);
    // public function create($request);
}