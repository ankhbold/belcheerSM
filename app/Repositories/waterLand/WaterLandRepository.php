<?php 
namespace App\Repositories\waterLand;

interface WaterLandRepository {

    public function all();
    
    public function find($id);
}