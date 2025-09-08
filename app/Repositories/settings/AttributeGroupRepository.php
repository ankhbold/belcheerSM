<?php 
namespace App\Repositories\settings;

interface AttributeGroupRepository {

    public function all();
    
    public function find($id);
    
    // public function update(request $request,$id);
}