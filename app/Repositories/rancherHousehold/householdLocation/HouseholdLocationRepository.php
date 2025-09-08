<?php namespace App\Repositories\rancherHousehold\householdLocation;

interface HouseholdLocationRepository {

    public function all();
    
    public function find($id);
}