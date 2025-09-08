<?php 
namespace App\Repositories\pasture;

interface CapacityOrderRepository {

    public function all();
    
    public function find($id);
    // public function create($request);
}