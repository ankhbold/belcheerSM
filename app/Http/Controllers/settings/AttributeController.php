<?php

namespace App\Http\Controllers\settings;

use DB;
use Illuminate\Routing\Controller as BaseController;
use \View as View;
use Illuminate\Http\Request;
use App\Models\settings\Attribute as AttributeModel;
use App\Models\settings\Attribute_group as AttributeGroupModel;
use App\Models\settings\Attribute_group_map;
use App\Models\settings\Attribute_group;
use App\Repositories\settings\AttributeRepository as attribute;
use \Response as Response;
use \Validator as Validator;


class AttributeController extends BaseController
{
    public $restful = true;
    protected $view_path;

    public function __construct(attribute $attribute)
    {
        $this->view_path = "attribute";
        $this->attribute = $attribute;
    }

    public function index(Request $request)
    {
        $searchQuery = $request->input('search');
        $attributes = $this->attribute->searchAttributes($searchQuery);

        return view($this->view_path . '.index', compact('attributes'));
    }

    public function create()
    {
        $number1 = $this->attribute->getNumber1();
        $number2 = $this->attribute->getNumber2();

        $data['number1'] = $number1;
        $data['number2'] = $number2;

        return view($this->view_path . '.add', $data);
    }

    public function store(Request $request)
    {
        $input = $request->input();

        $success = false;
        $returnResponse = null;
        $validator = Validator::make($input, AttributeModel::rules());
        $attribute = $this->attribute->create($input);

        return response()->json($returnResponse);
    }

    public function edit($id)
    {
        $attribute_groups = $this->attribute->attribute_groups($id);
        $data['attribute_groups'] = $attribute_groups;
        $number1 = $this->attribute->getNumber1();
        $data['number1'] = $number1;
        $data['id'] = $id;
        $attribute = $this->attribute->find($id);

        if (!$attribute) {
            abort(404);
        }

        return view($this->view_path . '.edit', compact('attribute'),$data);
    }


    public function editStore(Request $request)
    {
        $input = $request->input();
        $rules = [
        ];
        $validator = Validator::make($input, $rules);

        if ($validator->fails()) {
            return response()->json(['status' => false, 'message' => 'Validation failed'], 422);
        }
        $id = $request->input('id');

        $success = $this->attribute->update($request, $id);

        $returnResponse = ['status' => $success];

        return response()->json($returnResponse);
    }

    public function destroy($id)
    {
        $status = $this->attribute->delete($id);

        return response()->json($status);
    }

    public function getListData(Request $request)
    {
        return $this->attribute->getDatatableList($request);
    }
    public function show($id)
    {
        $attribute = $this->attribute->find($id);
        $data['view_path'] = $this->view_path;
        $data['attribute'] = $attribute;

        return View::make($this->view_path.'.index', $data);
    }
    public function getByDataType($data_type_id)
    {
        return $this->attribute->findByDataType($data_type_id);
    }
    public function getAttributeGroupName(Request $request){
        return $this->attribute->getAttributeGroupName($request);
    }  

    public function attachmentUpload(Request $request)
    {
        $input = $request->input();
        // Validate the request data
        $validator = Validator::make($request->all(), [
            'file' => 'required|max:100000'
        ]);
        if ($validator->fails()) {
            $data['success'] = 0;
            $data['error'] = $validator->errors()->first('file');// Error response
            return response()->json($data);
        }

        // Get the file from the request
        $file = $request->file('file');

        // Generate file path using attribute_id and layer_id and filename
        $attribute_id = $input["attribute_id"];
        $layer_id = $input["layer_id"];

        $fileName = $layer_id . '_' . $file->getClientOriginalName();
        // Move the file to the storage directory
        $newFile = $file->move(public_path('documents/' . $attribute_id . '/' . $layer_id), $fileName);

        // File::create(['path' => 'uploads/' . $fileName]);
        $data['success'] = 1;
        $data['message'] = 'Uploaded Successfully!';
        $data['filepath'] = 'documents/' . $attribute_id . '/' . $layer_id . '/' . $fileName;
        $data['extension'] = $file->getExtension();
        return response()->json($data);
    }

}
