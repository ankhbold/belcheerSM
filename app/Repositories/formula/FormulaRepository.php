<?php 

namespace App\Repositories\formula;

interface FormulaRepository {

    public function all();
    
    public function find($id);
}