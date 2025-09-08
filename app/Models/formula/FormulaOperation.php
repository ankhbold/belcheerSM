<?php

namespace App\Models\formula;

use App\Models\codelists\Codelists;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Model;

class FormulaOperation extends Model
{
    protected $table = 'pasture.ps_formula_operation';
    protected $primaryKey = 'id';

    public static function rules()
    {
        return  array(
            'operation_order' => 'required',
            'value_formula_id1' => 'required',
            'operation_type' => 'required',
            'value_formula_id2' => 'required',
        );
    }
    public function operationType()
    {
        return $this->belongsTo(Codelists::class, 'operation_type', 'id');
    }

    public function operationValueFirst()
    {
        return $this->belongsTo(FormulaVariable::class, 'value_formula_id1', 'id');
    }

    public function operationValueSecond()
    {
        return $this->belongsTo(FormulaVariable::class, 'value_formula_id2', 'id');
    }

    public function operationValueParent1()
    {
        return $this->belongsTo(FormulaOperation::class, 'value_parent_id1', 'id');
    }

    public function operationValueParent2()
    {
        return $this->belongsTo(FormulaOperation::class, 'value_parent_id2', 'id');
    }
}
