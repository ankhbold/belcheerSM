<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;                                         
use Illuminate\Database\Eloquent\Model;

class Aulevels extends Model
{
    protected $table = 'base.au_levels';
    protected $primaryKey = 'id';

    public static function rules()
    {
        return array(

        );
    }
}
