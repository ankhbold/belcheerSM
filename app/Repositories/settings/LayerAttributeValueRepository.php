<?php
namespace App\Repositories\settings;

interface LayerAttributeValueRepository {

    public function all();

    public function find($id);
}
