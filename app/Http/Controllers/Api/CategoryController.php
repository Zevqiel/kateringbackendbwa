<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\api\CategoryApiResource;
use App\Http\Resources\Api\CateringPackageApiResource;
use App\Models\Category;
use App\Models\CateringPackage;
use App\Models\City;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    //

    public function index() {

        $categories = Category::with(['cateringPackage'])->get();
        return CategoryApiResource::collection($categories);

    }

    public function show(Category $category) {

        $category->load(['cateringPackage', 'cateringPackage.city', 'cateringPackage.category', 'cateringPackage.tiers']);
        $category->loadCount('cateringPackage');

        return new CategoryApiResource($category);

    }

    public function filterPackage(Request $request) {

        $request->validate([
            'category_slug' => 'required|string',
            'city_slug' => 'required|string',
        ]);
        $category = Category::where('slug', $request->category_slug)->first();
        $city = City::where('slug', $request->city_slug)->first();

        if (!$category || !$city) {
            return response()->json(['message' => 'Category Or City Not Found'], 404);
        }

        $cateringPackage = CateringPackage::where('category_id', $category->id)
        ->where('city_id', $city->id)
        ->with(['city', 'kitchen', 'tiers', 'category'])
        ->get();

        return CateringPackageApiResource::collection($cateringPackage);

    }

}
