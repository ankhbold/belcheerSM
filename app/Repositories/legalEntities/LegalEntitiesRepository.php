<?php namespace App\Repositories\legalEntities;

interface LegalEntitiesRepository {

    public function all();
    
    public function find($id);
    // public function create($request);
}