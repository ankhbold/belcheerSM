<?php

namespace App\Imports;

use App\Repositories\settings\EloquentLayerAttributeValueRepository;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\ToModel;
use DB;
use App\Models\settings\LayerAttributeValue;
use App\Repositories\settings\LayerAttributeValueRepository as AttributeRepo;
use App\Models\settings\Attribute;

class AttributeImportHandler implements  ToCollection
{

    public function collection(Collection $rows)
    {
        $valueRepository = new EloquentLayerAttributeValueRepository();

        $attributeValueModel = new LayerAttributeValue;
        //хэдэн багана байгааг эхний мөрөөс авна
        $attributes = [];
        $column_size = $rows[0]->count();
        foreach ($rows->slice(1) as $row) {
            foreach(range(1,$column_size-2) as $index) {
                $data = null;
                $data['geom_id'] = $row[0];
                $data['attr_value'] = $row[$index];
                $data['short_name'] = $rows[0][$index];
                array_push($attributes, $data);
            }
        }
        foreach ($attributes as $attribute) {
            $attr = Attribute::select("id", "short_name", "name")->where('short_name', $attribute['short_name'])->get()->first();
            if (!$attr) {
            }
            $attribute['attribute_id'] = $attr->id;
            $valueRepository->update($attribute);
        }

        return $attributes;
    }
}
