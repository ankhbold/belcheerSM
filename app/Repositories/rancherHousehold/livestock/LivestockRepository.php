<?php namespace App\Repositories\rancherHousehold\livestock;

interface LivestockRepository {

    public function all();
    
    public function find($id);
    // public function create($request);
}