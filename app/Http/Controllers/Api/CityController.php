<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\Api\CityApiResource;
use App\Models\City;
use Illuminate\Http\Request;

class CityController extends Controller
{
    //

    public function index() {

        $cities = City::with(['cateringPackage'])->get();
        return CityApiResource::collection($cities);

    }

    public function show(City $city) {
        
        $city->load(['cateringPackage', 'cateringPackage.category', 'cateringPackage.tiers']);
        $city->loadCount('cateringPackage');

        return new CityApiResource($city);

    }

}
