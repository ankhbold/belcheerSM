<?php

namespace App\Http\Controllers\ShapeFileController;

use App\Http\Controllers\Controller;
use App\Repositories\baseLayers\EloquentBaseLayersRepository;
use App\Repositories\settings\EloquentAttributeGroupRepository;
use App\Repositories\settings\EloquentAttributeRepository;
use App\Repositories\settings\EloquentLayerAttributeRepository;
use App\Repositories\settings\EloquentLayerAttributeValueRepository;
use Illuminate\Http\Request;
use ShapeFile\ShapeFile;
use Shapefile\ShapefileException;
use Shapefile\ShapefileReader;

class ShapeFileController extends Controller
{

    public function readShapefile(Request $request)
    {
        $baseLayersRepo = new EloquentBaseLayersRepository();
        $layerAttributeValueRepo = new EloquentLayerAttributeValueRepository();
        $attributeRepo = new EloquentAttributeRepository();
        $attributeGroupRepo = new EloquentAttributeGroupRepository();
        $layerAttributeRepo = new EloquentLayerAttributeRepository();
        $created_records = null;
        $record_count = 0;
        $returnStatus = "success";
        $returnMessage = "Success";
        $data = null;
//        $request->validate([
//            'shx_file' => 'required|mimes:shx',
//        ]);
//        $request->validate([
//            'dbf_file' => 'required|mimes:dbf',
//        ]);
//        $request->validate([
//            'shp_file' => 'required|mimes:shp',
//        ]);

        $shx_file = $request['shx_file'];
        $dbf_file = $request['dbf_file'];
        $shp_file = $request['shp_file'];

        $files = $request['files'];
        foreach ([$shx_file, $dbf_file, $shp_file] as $file) {
            $fileName = $file->getClientOriginalName();
            $newFile = $file->move(public_path('shapes/'), $fileName);
        }

        $shapefile = new ShapefileReader($newFile->getPathname());

        while ($geometry = $shapefile->fetchRecord()) {
            if ($geometry->isDeleted()) {
                continue;
            }

            $data[$record_count]['geometry'] = $geometry->getWKT();
            $data[$record_count]['attributes'] = $geometry->getDataArray();

            $record_count++;
        }

        foreach ($data as $record) {
            $input['layer_code_classify_id'] = $request['classify'];
            $input['layer_type_id'] = $request['layer_type'];
            $input['name'] = $request['name'];
            $input['geometry_type'] = 'wkt';
            $input['coords'] = $record['geometry'];
            $saved_geometry = $baseLayersRepo->create($input)->getData();

            foreach (array_keys($record['attributes']) as $attribute_short_name) {
                $newLayerAttributeValue = null;
                $attribute = $attributeRepo->findByShortName($attribute_short_name);

                //аттрибут байвал шууд өгөгдөлөө оруулна, байхгүй бол шинэ аттрибут, layer_attribute үүсгэнэ
                if ($attribute) {
                    $newLayerAttributeValue['attribute_id'] = $attribute->id;
                    $existingLayerAttribute = $layerAttributeRepo->findByAttributeAndLayerType($attribute->id, $request['layer_type']);
                    if(!$existingLayerAttribute) {
                        $newLayerAttribute['attribute_id'] = $attribute->id;
                        $newLayerAttribute['layer_type_id'] = $request['layer_type'];

                        $layerAttributeRepo->create($newLayerAttribute);
                    }
                } else {
                    $newAttribute['attribute_code'] = null;
			        $newAttribute['attribute_short_name'] = $attribute_short_name;
			        $newAttribute['attribute_name'] = $attribute_short_name;
			        $newAttribute['attribute_data_type'] = 901; // default data type is text
			        $newAttribute['attribute_description'] = "";
			        $newAttribute['attribute_max_value'] = null;
			        $newAttribute['attribute_min_value'] = null;
                    $savedAttribute = $attributeRepo->create($newAttribute);

                    $newLayerAttribute['attribute_id'] = $savedAttribute->id;
                    $newLayerAttribute['layer_type_id'] = $request['layer_type'];

                    $layerAttributeRepo->create($newLayerAttribute);

                    $newLayerAttributeValue['attribute_id'] = $savedAttribute->id;
                }
                //Танигдахгүй тэмдэгтийг крилл рүү хөрвүүнэ
                $convertedData = iconv('UTF-8', 'ISO-8859-1', $record['attributes'][$attribute_short_name]);
                $newLayerAttributeValue['geom_id'] = $saved_geometry->data->baseLayer->id;
                $newLayerAttributeValue['attr_value'] = $convertedData;

                $savedValue = $layerAttributeValueRepo->create($newLayerAttributeValue);
                $created_records[$savedValue->id] = $savedValue;

            }
        }

        return response()->json(array('status' => $returnStatus, 'message' => $returnMessage, 'data' => $created_records));
    }
}
