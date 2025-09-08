<?php

namespace App\Models\formula;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Formula extends Model
{
    use HasFactory;
    protected $table = 'pasture.ps_formula';
    protected $primaryKey = 'id';

    public static function rules()
    {
        return array(
            'name' => 'required',
            'description' => 'required',
            'is_active' => 'required',
        );
    }
    public function operations()
    {
        return $this->hasMany('FormulaOperation', 'formula_id');
    }
}
