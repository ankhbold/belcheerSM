<?php

namespace App\Models\formula;

use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Model;

class FormulaVariable extends Model
{
    protected $table = 'pasture.ps_formula_variable';
    protected $primaryKey = 'id';

    public static function rules()
    {
        return  array(
            'formula_id' => 'required',
            'schema_name' => 'required',
            'table_name' => 'required',
            'column_name' => 'required',
        );
    }
}
