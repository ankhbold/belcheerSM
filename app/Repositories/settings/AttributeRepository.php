<?php 
namespace App\Repositories\settings;

interface AttributeRepository {

    public function all();
    
    public function find($id);
}