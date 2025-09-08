<?php 
namespace App\Repositories\settings\layerType;

interface LayerTypeRepository {

    public function all();
    
    public function find($id);
}