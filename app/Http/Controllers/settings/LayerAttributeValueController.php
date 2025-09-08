<?php

namespace App\Http\Controllers\settings;

use App\Models\settings\LayerAttributeValue;
use DB;
use Illuminate\Routing\Controller as BaseController;
use \View as View;
use Illuminate\Http\Request;
use App\Repositories\settings\LayerAttributeValueRepository as AttributeRepo;
use \Response as Response;
use \Validator as Validator;


class LayerAttributeValueController extends BaseController
{
    public $restful = true;
    private AttributeRepo $valueRepository;

    public function __construct(AttributeRepo $valueRepository)
    {
        $this->valueRepository = $valueRepository;
    }

    public function store(Request $request)
    {
        $input = $request->input();
        $validator = Validator::make($input, LayerAttributeValue::rules());

        if ($validator->fails()) {
            return response()->json(['status' => false, 'message' => 'Validation failed'], 422);
        }

        $success = $this->valueRepository->create($input);
        $returnResponse = ['status' => $success];


        return response()->json($returnResponse);
    }
    public function editStore(Request $request)
    {
        $input = $request->input();
        $validator = Validator::make($input, LayerAttributeValue::rules());

        if ($validator->fails()) {
            return response()->json(['status' => false, 'message' => 'Validation failed'], 422);
        }

        $success = $this->valueRepository->update($input);
        $returnResponse = ['status' => $success];


        return response()->json($returnResponse);
    }
    public function editStoreMulti(Request $request)
    {
        $data = $request->input()["data"];
        foreach ($data as $input) {
            $validator = Validator::make($input, LayerAttributeValue::rules());
            if ($validator->fails()) {
                continue;
            }
            $success = $this->valueRepository->update($input);
        }
        $returnResponse = ['status' => $success];

        return response()->json($returnResponse);
    }

    public function destroy($id)
    {
        $status = $this->valueRepository->delete($id);
        return response()->json($status);
    }

    public function findByGeomId($id) {
        return $this->valueRepository->findByGeomId($id);
    }
}
