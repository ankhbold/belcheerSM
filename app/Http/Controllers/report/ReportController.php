<?php

namespace App\Http\Controllers\report;

//report
use App\Reports\BaseLayersReport;

//repo
use App\Repositories\report\ReportRepository as reportRepo;

use DB;
use Illuminate\Routing\Controller as BaseController;
use \View as View;
use Illuminate\Http\Request;
use \Validator as Validator;

class ReportController extends BaseController
{
    public $restful = true;
    protected $view_path;

    public function __construct(reportRepo $reportRepo)
    {
        $this->view_path = "report";
        $this->reportRepo = $reportRepo;
    }

    public function index()
    {
        return view($this->view_path . '.index');
    }

    public function getReport(Request $request)
    {
        $input = $request->input();
        if ($input['reportValue'] == 1) {
            $reportData = $this->reportRepo->getBaseLayerReportDatatableList();

            return View::make($this->view_path . '.report1_base_layer');
        } 
    }

    public function getBaseLayerReport(Request $request)
    {
        return $this->reportRepo->getBaseLayerReportDatatableList();
    }

    public function exportReport(Request $request)
    {
        $input = $request->input();

        $report_type = $input['report_type'];
        if ($report_type == '1') {
            return (new BaseLayersReport())->download('Тайлан.xlsx');
        }
    }

}