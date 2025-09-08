<?php namespace App\Repositories\rancherHousehold\householdMember;

interface HouseholdMemberRepository {

    public function all();
    
    public function find($id);
    // public function create($request);
}