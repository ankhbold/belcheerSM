<?php

namespace App\Models\systemSettings;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Codelist extends Model
{
    use HasFactory;
    protected $table = 'codelists.cl_codelists';
    protected $primaryKey = 'id';

    public static function rules()
    {
        return array(
            'code' => 'required',
            'name' => 'required',
            'name_en' => 'required'
        );
    }
    
    public function children()
    {
        return $this->hasMany(Codelist::class, 'parent_id');
    }
}