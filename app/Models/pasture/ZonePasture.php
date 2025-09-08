<?php
namespace App\Models\pasture;
use App\Models\settings\LayerCodeClassify;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
class ZonePasture extends Model
{
    use HasFactory;
    protected $table = 'pasture.ps_set_zone_pasture_type';
    protected $primaryKey = 'id';
    public static function rules()
    {
        return array(
            'pasture_type' => 'required',
            'zone_type' => 'required',
        );
    }
    public function layerClassify() {
        return $this->belongsTo(LayerCodeClassify::class, 'zone_type');
    }
}
