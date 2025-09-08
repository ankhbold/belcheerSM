<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind('App\Repositories\systemSettings\user\UserRepository', 'App\Repositories\systemSettings\user\EloquentUserRepository');
        $this->app->bind('App\Repositories\legalEntities\LegalEntitiesRepository', 'App\Repositories\legalEntities\EloquentLegalEntitiesRepository');
        $this->app->bind('App\Repositories\profCompany\ProfCompanyRepository', 'App\Repositories\profCompany\EloquentProfCompanyRepository');
        $this->app->bind('App\Repositories\profCompany\ProfStaffRepository', 'App\Repositories\profCompany\EloquentProfStaffRepository');
        $this->app->bind('App\Repositories\parcel\ParcelRepository', 'App\Repositories\parcel\EloquentParcelRepository');
        $this->app->bind('App\Repositories\settings\layerType\LayerTypeRepository', 'App\Repositories\settings\layerType\EloquentLayerTypeRepository');
        $this->app->bind('App\Repositories\settings\AttributeRepository', 'App\Repositories\settings\EloquentAttributeRepository');
        $this->app->bind('App\Repositories\settings\LayerAttributeValueRepository','App\Repositories\settings\EloquentLayerAttributeValueRepository');
        $this->app->bind('App\Repositories\settings\LayerAttributeRepository','App\Repositories\settings\EloquentLayerAttributeRepository');
        $this->app->bind('App\Repositories\waterLand\WaterLandRepository', 'App\Repositories\waterLand\EloquentWaterLandRepository');
        $this->app->bind('App\Repositories\settings\AttributeGroupRepository', 'App\Repositories\settings\EloquentAttributeGroupRepository');
        $this->app->bind('App\Repositories\settings\layerCodeClassify\LayerCodeClassifyRepository', 'App\Repositories\settings\layerCodeClassify\EloquentLayerCodeClassifyRepository');
        $this->app->bind('App\Repositories\systemSettings\permission\PermissionRepository', 'App\Repositories\systemSettings\permission\EloquentPermissionRepository');
        $this->app->bind('App\Repositories\systemSettings\role\RoleRepository','App\Repositories\systemSettings\role\EloquentRoleRepository');
        $this->app->bind('App\Repositories\systemSettings\role_menu\RoleMenuRepository','App\Repositories\systemSettings\role_menu\EloquentRoleMenuRepository');
        $this->app->bind('App\Repositories\systemSettings\role_user\RoleUserRepository','App\Repositories\systemSettings\role_user\EloquentRoleUserRepository');
        $this->app->bind('App\Repositories\systemSettings\role_permission\RolePermissionRepository','App\Repositories\systemSettings\role_permission\EloquentRolePermissionRepository');
        $this->app->bind('App\Repositories\systemSettings\menu\MenuRepository','App\Repositories\systemSettings\menu\EloquentMenuRepository');
        $this->app->bind('App\Repositories\systemSettings\api\ApiRepository','App\Repositories\systemSettings\api\EloquentApiRepository');
        $this->app->bind('App\Repositories\rancherHousehold\RancherHouseholdRepository','App\Repositories\rancherHousehold\EloquentRancherHouseholdRepository');
        $this->app->bind('App\Repositories\systemSettings\role_layer_type\RoleLayerTypeRepository','App\Repositories\systemSettings\role_layer_type\EloquentRoleLayerTypeRepository');
        $this->app->bind('App\Repositories\rancherHousehold\householdMember\HouseholdMemberRepository','App\Repositories\rancherHousehold\householdMember\EloquentHouseholdMemberRepository');
        $this->app->bind('App\Repositories\rancherHousehold\householdLocation\HouseholdLocationRepository','App\Repositories\rancherHousehold\householdLocation\EloquentHouseholdLocationRepository');
        $this->app->bind('App\Repositories\pasture\CapacityOrderRepository','App\Repositories\pasture\EloquentCapacityOrderRepository');
        $this->app->bind('App\Repositories\pasture\CapacityLayerMapRepository','App\Repositories\pasture\EloquentCapacityLayerMapRepository');
        $this->app->bind('App\Repositories\baseLayers\BaseLayersRepository','App\Repositories\baseLayers\EloquentBaseLayersRepository');
        $this->app->bind('App\Repositories\pasture\zonePasture\ZonePastureRepository','App\Repositories\pasture\zonePasture\EloquentZonePastureRepository');
        $this->app->bind('App\Repositories\pasture\pastureCapacity\PastureCapacityRepository','App\Repositories\pasture\pastureCapacity\EloquentPastureCapacityRepository');
        $this->app->bind('App\Repositories\formula\FormulaRepository', 'App\Repositories\formula\EloquentFormulaRepository');
        $this->app->bind('App\Repositories\systemSettings\codelist\CodelistRepository','App\Repositories\systemSettings\codelist\EloquentCodelistRepository');
        $this->app->bind('App\Repositories\map\MapRepository','App\Repositories\map\EloquentMapRepository');
        $this->app->bind('App\Repositories\auLevels\AuLevelsRepository','App\Repositories\auLevels\EloquentAuLevelsRepository');
        $this->app->bind('App\Repositories\pasture\capacityOrderPersonGroup\CapacityOrderPersonGroupRepository','App\Repositories\pasture\capacityOrderPersonGroup\EloquentCapacityOrderPersonRepository');
        $this->app->bind('App\Repositories\rancherHousehold\livestock\LivestockRepository','App\Repositories\rancherHousehold\livestock\EloquentLivestockRepository');
        $this->app->bind('App\Repositories\report\ReportRepository','App\Repositories\report\EloquentReportRepository');
        $this->app->bind('App\Repositories\pasture\pastureCapacity\pastureCapacityMap\PastureCapacityMapRepository','App\Repositories\pasture\pastureCapacity\pastureCapacityMap\EloquentPastureCapacityMapRepository');
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
