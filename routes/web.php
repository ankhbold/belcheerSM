<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\baseLayers\BaseLayersController;
use App\Http\Controllers\excelImportController\ExcelImportController;
use App\Http\Controllers\formula\FormulaController;
use App\Http\Controllers\legalEntities\LegalEntitiesController;
use App\Http\Controllers\login\LoginController;
use App\Http\Controllers\login\SignupController;
use App\Http\Controllers\pasture\CapacityLayerMapController;
use App\Http\Controllers\pasture\CapacityOrderController;
use App\Http\Controllers\pasture\pastureCapacity\PastureCapacityController;
use App\Http\Controllers\pasture\ZonePastureController;
use App\Http\Controllers\profCompany\ProfCompanyController;
use App\Http\Controllers\profCompany\ProfStaffController;
use App\Http\Controllers\rancherHousehold\RancherHouseholdController;
use App\Http\Controllers\settings\AttributeController;
use App\Http\Controllers\settings\AttributeGroupController;
use App\Http\Controllers\settings\LayerAttributeValueController;
use App\Http\Controllers\settings\LayerCodeClassifyController;
use App\Http\Controllers\settings\LayerTypeController;
use App\Http\Controllers\ShapeFileController\ShapeFileController;
use App\Http\Controllers\systemSettings\ApiController;
use App\Http\Controllers\systemSettings\MenuController;
use App\Http\Controllers\systemSettings\PermissionController;
use App\Http\Controllers\systemSettings\RoleController;
use App\Http\Controllers\systemSettings\RoleLayerTypeController;
use App\Http\Controllers\systemSettings\RoleMenuController;
use App\Http\Controllers\systemSettings\RolePermissionController;
use App\Http\Controllers\systemSettings\RoleUserController;
use App\Http\Controllers\systemSettings\UserController;
use App\Http\Controllers\waterLand\WaterLandController;
use App\Http\Controllers\XypSign\XypController;
use App\Http\Controllers\systemSettings\CodelistController;
use App\Http\Controllers\report\ReportController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/
// home routes
Route::any('/', 'WebController@home');
Route::any('/geominfo', 'WebController@getGeomInfo');
// Route::get('/', function () {
//     return view('home');
// });

Route::get('/login', function () {
    return view('home_sign.login');
});

Route::post('/signup', [SignupController::class, 'signup'])->name('signup.post');

Route::get('/signup', function () {
    return view('home_sign.signup');
})->name('signup');

Route::post('/login', [LoginController::class, 'login']);
Route::post('/register', [LoginController::class, 'register']);
Route::any('/logout', [LoginController::class, 'logout']);


Route::get('/admin/dashboard', function () {
    return view('dashboard/index');
});

//legalEntities
Route::resource('/legal/entities', LegalEntitiesController::class);
Route::any('/legal/entities/datalist', [LegalEntitiesController::class, 'getListData']);
Route::post('/legal/entities/update/{id}', [LegalEntitiesController::class, 'update']);
Route::any('/sum_duureg', [LegalEntitiesController::class, 'auLevels2']);
Route::any('/bag_khoroo', [LegalEntitiesController::class, 'auLevels3']);
Route::get('/person/search/register', [LegalEntitiesController::class, 'searchByRegister'],)->name('prof.company.person.search');

//profcompany
// Route::resource('/admin/prof/company', ProfCompanyController::class);
Route::get('/admin/prof/company', [ProfCompanyController::class, 'index' ]);
Route::get('/admin/prof/company/general', [ProfCompanyController::class, 'general']);
Route::delete('/admin/prof/company/delete/{id}', [ProfCompanyController::class, 'destroy']);
Route::get('/admin/prof/company/{id}/tab', [ProfStaffController::class, 'index']);
Route::any('/admin/prof/company/create', [ProfCompanyController::class, 'create']);
Route::any('/admin/prof/company/company', [ProfCompanyController::class, 'create_company']);
Route::any('/prof/company/datalist', [ProfCompanyController::class, 'getListData']);
Route::any('/prof/company/save', [ProfCompanyController::class, 'saveProfCompany']);
Route::any('/prof/company/update', [ProfCompanyController::class, 'update']);

// Route::any('/admin/prof/company/{id}/tab_general', [ProfCompanyController::class, 'showTabGeneral']);

// Route::get('/admin/prof/company/{id}/tab', [ProfStaffController::class, 'tab']);
Route::resource('/admin/prof/company/{id}/tab_general', ProfStaffController:: class);
Route::any('/admin/prof/company/tab_general/datalist', [ProfStaffController::class, 'getListData']);
Route::any('/prof/staff/sub', [ProfStaffController::class, 'addSub']);
Route::any('/prof/staff/save', [ProfStaffController::class, 'saveProfStaff']);


//settings
// Route::resource('/pastur_base_settings/{id}/tab_general', ProfStaffController::class,  [
//     'names' => 'admin.prof.staff'
// ]);

//layer type
Route::resource('/layer_type', LayerTypeController::class);
Route::any('/layer_type/datalist', [LayerTypeController::class, 'getListData']);
Route::post('/layer_type/update', [LayerTypeController::class, 'update']);
Route::any('/layer_type/data/{id}', [LayerTypeController::class, 'getChildRowData']);
Route::get('/get-child-types/{parentId}', [LayerTypeController::class, 'getChildTypes']);

//layer code classify
Route::resource('/layer_code_classify', LayerCodeClassifyController::class);
Route::any('/layer_code_classify/datalist', [LayerCodeClassifyController::class, 'getListData']);
// Route::any('/settings/layerCodeClassify/edit/{id}', [LayerCodeClassifyController::class, 'update']);
Route::post('/layer_code_classify/update', [LayerCodeClassifyController::class, 'editStore']);
Route::any('/layer_code_classify/data/{id}', [LayerCodeClassifyController::class, 'getChildRowData']);
Route::get('/get-child-codes/{parentId}', [LayerCodeClassifyController::class, 'getChildTypes']);
Route::get('/get-layer-type/{id}', [LayerCodeClassifyController::class, 'getLayerType']);
Route::post('/get-layer-attribute', [LayerCodeClassifyController::class, 'getLayerAttribute']);

//attribute
Route::resource('/attribute', AttributeController::class);
Route::any('/attribute/datalist', [AttributeController::class, 'getListData']);
Route::get('/settings/attribute/create', [AttributeController::class, 'create']);
Route::post('/settings/attribute/update', [AttributeController::class, 'editStore']);
Route::any('/settings/attribute/save', [AttributeController::class, 'store']);
Route::get('/settings/attribute/getByDataType/{data_type_id}', [AttributeController::class, 'getByDataType']);
Route::post('/settings/attribute/attachmentUpload', [AttributeController::class, 'attachmentUpload']);
Route::post('/settings/attribute/getByShortName', [AttributeController::class, 'getByShortName']);
Route::any('/get/name/byattribute', [AttributeController::class, 'getAttributeGroupName']);

//attribute_group
Route::resource('/attribute_group', AttributeGroupController::class);
Route::any('/attribute/group/datalist', [AttributeGroupController::class, 'getListData']);
Route::get('/settings/attribute_group/create', [AttributeGroupController::class, 'create']);
Route::post('/settings/attribute_group/update', [AttributeGroupController::class, 'editStore']);
Route::any('/settings/attribute_group/save', [AttributeGroupController::class, 'store']);

//water_land
Route::resource('/water_land', WaterLandController::class);
Route::any('/water_land/datalist', [WaterLandController::class, 'getListData']);
Route::get('/water_land/get_geometry/{id}', [WaterLandController::class, 'getGeometryById']);
Route::any('/water/land/save', [WaterLandController::class, 'store']);
Route::get('/water/land/create', [WaterLandController::class, 'create']);
Route::post('/water/land/update', [WaterLandController::class, 'editStore']);

//layer_attribute
Route::post('/layer_attribute_value/update', [LayerAttributeValueController::class, 'editStore']);
Route::post('/layer_attribute_value/updateMulti', [LayerAttributeValueController::class, 'editStoreMulti']);
Route::delete('/layer_attribute_value/delete/{id}', [LayerAttributeValueController::class, 'destroy']);
Route::any('/layer_attribute_value/save', [LayerAttributeValueController::class, 'store']);
Route::get('/layer_attribute_value/by_geom/{id}', [LayerAttributeValueController::class, 'findByGeomId']);

//user
Route::resource('/user', UserController::class)->only(['index', 'create', 'edit', 'update',]);
Route::any('/user/datalist', [UserController::class, 'getListData'])->name('user.datalist');
Route::any('/user/save', [UserController::class, 'store']);
Route::delete('/user/{id}', [UserController::class, 'destroy']);
Route::post('/user/{id}/edit', [UserController::class, 'update']);

//permission
Route::resource('/permission', PermissionController::class);
Route::post('/permission/datalist', [PermissionController::class, 'getListData']);
Route::any('/permission/save', [PermissionController::class, 'store']);
Route::any('/permission/{id}', [PermissionController::class, 'destroy']);
Route::post('/permission/edit}', [PermissionController::class, 'update']);

//role
Route::resource('/role', RoleController::class)->only(['index', 'create', 'store', 'edit', 'update', 'delete']);
Route::any('/role/datalist', [RoleController::class, 'getListData']);
Route::get('/role/general', [RoleController::class, 'general']);
Route::get('/role/{id}/tab', [RoleController::class, 'editDetails']);
Route::delete('/role/{id}', [RoleController::class, 'destroy']);
Route::any('/role/save', [RoleController::class, 'store']);

//codelist
Route::resource('/codelist', CodelistController::class)->only(['index', 'create', 'store', 'edit', 'update', 'delete']);
Route::any('/codelist/datalist', [CodelistController::class, 'getListData']);
Route::delete('/codelist/{id}', [CodelistController::class, 'destroy']);
Route::post('/codelist/{id}/edit', [CodelistController::class, 'edit']);
Route::post('/codelist/{id}', [CodelistController::class, 'update']);
Route::any('/codelist/data/{id}', [CodelistController::class, 'getChildRowData']);

//rolemenu
Route::post('/role/menu/datalist', [RoleMenuController::class, 'getListData']);
Route::resource('/role/menu', RoleMenuController::class)->only(['index', 'create', 'store', 'edit', 'update', 'delete']);
Route::any('/role/menu/save', [RoleMenuController::class, 'store']);
Route::delete('/role/menu/{id}', [RoleMenuController::class, 'destroy']);

//roleuser
Route::post('/role/user/datalist', [RoleUserController::class, 'getListData']);
// Route::resource('/role/user', RoleUserController::class)->only(['index', 'create', 'store','edit', 'update', 'delete']);

//rolepermission
Route::post('/role/permission/datalist', [RolePermissionController::class, 'getListData'])->name('role.permission.datalist');
Route::resource('/role/permission', RolePermissionController::class)->only(['index', 'create', 'store', 'edit', 'update', 'delete'])->names([
    'index' => 'role.permission.index',
    'create' => 'role.permission.create',
    'store' => 'role.permission.store',
    'edit' => 'role.permission.edit',
    'update' => 'role.permission.update',
    'delete' => 'role.permission.delete',
]);
Route::get('/role/permission/{id}', [RoleController::class, 'editDetails']);
Route::get('role/permission/{role_id}/{menu_id}/edit', [RolePermissionController::class, 'edit']);
Route::any('/role/permission/save/{id}', [RolePermissionController::class, 'update']);


//roleLayerType
Route::post('/role/layer_type/datalist/{id}', [RoleLayerTypeController::class, 'getListData'])->name('role.layer_type.datalist');
Route::get('/role/layer_type/{id}', [RoleLayerTypeController::class, 'index'])->name('role.layertype.index');

//CapacityOrder
Route::post('/capacityOrder/datalist', [CapacityOrderController::class, 'getListData']);
Route::get('/capacityOrder/{id}/tab', [CapacityOrderController::class, 'edit']);
Route::any('/capacityOrder/general', [CapacityOrderController::class, 'general']);
Route::resource('/capacityOrder', CapacityOrderController::class);
Route::get('/capacityOrder/create', [CapacityOrderController::class, 'create']);
Route::post('/capacityOrder', [CapacityOrderController::class, 'store']);
Route::get('/capacityOrder/rancherHousehold/add/{id}', [CapacityOrderController::class, 'addRancherHousehold']);
Route::post('/capacityOrder/rancherHousehold/store', [CapacityOrderController::class, 'storeRancherHousehold']);
Route::get('/household/info', [CapacityOrderController::class, 'getRancherHouseholdInformation']);
Route::get('/household/location', [CapacityOrderController::class, 'getRancherHouseholdLocation']);

//PastureCapacity
//PastureCapacityBiomassValue
Route::post('/pasture_capacity_map/store', [PastureCapacityController::class, 'storeTestValues']);
Route::get('/pasture_capacity/{id}/tab', [PastureCapacityController::class, 'calculate']);
Route::post('/pasture_capacity/calculate/{id}', [PastureCapacityController::class, 'calculatePastureCapacity']);
Route::post('/pasture_capacity/calculate_total_livestock/{id}', [PastureCapacityController::class, 'calculatePastureCapacityForTotalLivestock']);
Route::post('/pasture_capacity/calculate_seasons/{id}', [PastureCapacityController::class, 'calculatePastureCapacitySeasons']);
Route::post('/pasture_capacity/save_all', [PastureCapacityController::class, 'saveAll']);
Route::post('/pasture_capacity/calculate_all/{id}', [PastureCapacityController::class, 'calculateAll']);
Route::post('/pasture_map/get_names', [PastureCapacityController::class, 'getPastureMapNames']);

Route::resource('/pasture_capacity', PastureCapacityController::class);



//CapacityLayerMapRepository
Route::resource('/capacityLayerMap', CapacityLayerMapController::class)->only(['create', 'store', 'edit', 'update', 'destroy']);

Route::post('/capacityLayerMap/datalist/{capacityOrderId}', [CapacityLayerMapController::class, 'getListData']);
Route::post('/capacityLayerMap/location/store', [CapacityLayerMapController::class, 'storeLocation']);
Route::get('/capacityLayerMap/{id}/edit', [CapacityLayerMapController::class, 'edit']);
Route::post('/capacityLayerMap/store/{id}', [CapacityLayerMapController::class, 'store']);

//Formula
Route::resource('/formula', FormulaController::class);
Route::post('/formula/datalist', [FormulaController::class, 'getListData']);
Route::get('/formula/general', [FormulaController::class, 'general']);
Route::get('/formula/{id}/tab', [FormulaController::class, 'editDetails']);
Route::any('/formula/order', [FormulaController::class, 'order']);
Route::get('/formula/create', [FormulaController::class, 'create']);
Route::any('/formula/operation/{id}/edit', [FormulaController::class, 'edit']);
Route::any('/formula/operation/{id}/update', [FormulaController::class, 'update']);
Route::get('/formula/order/create/', [FormulaController::class, 'ordercreate']);
Route::any('/formula/order/datalist', [FormulaController::class, 'getListOrderData']);
Route::any('/formula/variable/datalist', [FormulaController::class, 'getListVariableData']);
Route::any('/formula/{id}', [FormulaController::class, 'destroy']);
Route::any('/formula/operation/delete/{id}', [FormulaController::class, 'OperationDestroy']);

//api
Route::resource('/api', ApiController::class);
Route::any('/settings/api/save', [ApiController::class, 'store']);
Route::any('/api/datalist', [ApiController::class, 'getListData']);
Route::any('/api/{id}/edit', [ApiController::class, 'update']);

//BaseLayer
Route::resource('/base_layer', BaseLayersController::class);
Route::any('/base_layer/datalist', [BaseLayersController::class, 'getListData']);
Route::any('/base_layer/layer_types', [BaseLayersController::class, 'getLayerTypes'])->name('baselayer.layertypes');
Route::any('/base_layer/layer_code_classify', [BaseLayersController::class, 'getLayerCodeClassify'])->name('baselayer.getLayerCodeClassify');;
Route::any('/get/stat/byaimag', [BaseLayersController::class, 'getStatByAimag']);
Route::any('/get/stat/bysum/{id}', [BaseLayersController::class, 'getStatBySum']);
Route::any('/get/layer_legend/{id}', [BaseLayersController::class, 'getLegendStyle']);

//ZonePastureType
Route::resource('/zone_pasture', ZonePastureController::class);
Route::any('/zone_pasture/season_coeff', [ZonePastureController::class, 'getSeasonCoeff']);
Route::any('/zone_pasture/season_coeff/edit', [ZonePastureController::class, 'editSeason']);
Route::any('/zone_pasture/uses_percent', [ZonePastureController::class, 'getUsesPercent']);
Route::any('/zone_pasture/uses_percent/edit', [ZonePastureController::class, 'editUsesPercent']);
Route::any('/zone_pasture/use_start_end_date', [ZonePastureController::class, 'getUseStartEndDate']);
Route::any('/zone_pasture/use_start_end_date/edit', [ZonePastureController::class, 'editUseStartEndDate']);
Route::any('/zone_pasture/use_days', [ZonePastureController::class, 'getUseDays']);
Route::any('/zone_pasture/sheep_unit_crop', [ZonePastureController::class, 'getSheepUnitCrop']);
Route::any('/zone_pasture/sheep_unit_crop/edit', [ZonePastureController::class, 'editSheepUnitCrop']);
Route::any('/zone_pasture/monthly_coeff_value', [ZonePastureController::class, 'getMonthlyCoeffValue']);
Route::any('/zone_pasture/livestock', [ZonePastureController::class, 'getLivestocksToSheepCoeff']);
Route::any('/zone_pasture/livestock/edit', [ZonePastureController::class, 'editLivestocksToSheepCoeff']);

//menu
Route::get('/menu', [MenuController::class, 'index'])->name('menu.custom_index');
Route::get('/menu/create', [MenuController::class, 'create'])->name('menu.custom_create');
Route::resource('/menu', MenuController::class, ['except' => ['index', 'create', 'store', 'edit', 'update',]]);
Route::post('/menu/datalist', [MenuController::class, 'getListData'])->name('menu.datalist');
Route::any('/menu/{id}/edit', [MenuController::class, 'edit']);
Route::post('/menu/{id}/submit', [MenuController::class, 'update']);
Route::post('/menu/save', [MenuController::class, 'store']);
Route::any('/menu/{id}/delete', [MenuController::class, 'destroy']);

Route::get('/point/registration', function () {
    return view('point_registration/index');
});

Route::get('/monitoring/records', function () {
    return view('monitoring_records/index');
});

//malchin orh
Route::any('/household/datalist', [RancherHouseholdController::class, 'getListData']);
Route::post('/household/datalist/season', [RancherHouseholdController::class, 'getSeasonListData']);
Route::get('/household/search', [RancherHouseholdController::class, 'search']);
Route::get('/boss/search', [RancherHouseholdController::class, 'searchBoss']);
Route::get('/household/registration/general', [RancherHouseholdController::class, 'general']);
Route::get('/household/registration/{id}/tab', [RancherHouseholdController::class, 'editDetails']);
Route::post('/household/registration/storeMember', [RancherHouseholdController::class, 'storeMember']);
Route::delete('/household/registration/deleteMember/{id}', [RancherHouseholdController::class, 'deleteMember']);
Route::post('/household/registration/updateBoss/{id}', [RancherHouseholdController::class, 'updateBoss']);
Route::post('/household/registration/storeSeason', [RancherHouseholdController::class, 'storeSeason']);
Route::delete('/household/registration/deleteSeason/{id}', [RancherHouseholdController::class, 'deleteSeason']);
Route::post('/household/location/store', [RancherHouseholdController::class, 'storeLocation']);
Route::resource('/household/registration', RancherHouseholdController::class);

//livestock
Route::post('/household/datalist/livestock', [RancherHouseholdController::class, 'getLivestockListData']);
Route::get('/livestock/{id}/{year}/edit', [RancherHouseholdController::class, 'editLivestock']);
Route::put('/livestock/update/{id}', [RancherHouseholdController::class, 'updateLivestock']);

Route::get('/number/pastures', function () {
    return view('number_pastures/index');
});

Route::get('/registration/names/land/water', function () {
    return view('registration_names_land_water/index');
});

Route::get('/user', function () {
    return view('systemSettings/user/index');
});

Route::get('/right/system', function () {
    return view('right_system/index');
});

Route::get('/order', function () {
    return view('order/index');
});

// HUR DAN
Route::post('/service', [XypController::class, 'xypClientSignature'])->name('service');
Route::post('/otp', [XypController::class, 'otpApprove'])->name('otp');
Route::post('/clientOTP', [XypController::class, 'xypClientOTP'])->name('clientOTP');

//shape_reader
Route::post('/shape_reader', [ShapeFileController::class, 'readShapefile']);

//excel_import
Route::get('/import-excel', [ExcelImportController::class, 'index'])->name('import.excel');
Route::post('/import-excel', [ExcelImportController::class, 'import']);

//map datas
Route::any('/map/layerstyle/bylayerid', 'WebController@getLayerStyles');

//report 
Route::get('/report', [ReportController::class, 'index']);
Route::post('/report/by/id', [ReportController::class, 'getReport']);
Route::any('/report/export', [ReportController::class, 'exportReport']);
Route::post('/report/base_layer/datalist', [ReportController::class, 'getBaseLayerReport']);