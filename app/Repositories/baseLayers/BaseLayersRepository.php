<?php namespace App\Repositories\baseLayers;

interface BaseLayersRepository {

    public function all();
    
    public function find($id);
    // public function create($request);
}