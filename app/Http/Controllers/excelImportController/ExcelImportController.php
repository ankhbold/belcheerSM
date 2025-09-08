<?php

namespace App\Http\Controllers\excelImportController;

use App\Http\Controllers\Controller;
use App\Imports\AttributeImportHandler;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use \View as View;

class ExcelImportController extends Controller
{
    public $restful = true;
    protected $view_path;

    public function __construct()
    {
        $this->view_path = "excel_import";
    }
    public function import(Request $request)
    {
        try {
            // Validate the uploaded file
            $request->validate([
                'file' => 'required|mimes:xlsx,xls',
            ]);

            // Get the uploaded file
            $file = $request->file('file');
            // Process the Excel file
            $excel = Excel::import(new AttributeImportHandler, $file);
            $result = redirect()->back()->with('success', 'Excel file imported successfully!');
        } catch (\ErrorException $errorException) {
            $result = "Өгөгдөл оруулах үед алдаа гарлаа:" . $errorException->getMessage();
        }
        return $result;
    }

    public function index()
    {
        return View::make($this->view_path . '.index');
    }
}
