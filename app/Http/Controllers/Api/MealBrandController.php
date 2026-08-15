<?php

namespace App\Http\Controllers\Api;

use App\Action\Api\GetBestSellsAction;
use App\Action\Api\GetBrandsAction;
use App\Action\Api\GetHotMealsAction;
use App\Action\Api\GetMealSliderAction;
use App\Http\Controllers\Controller;
use App\Http\Resources\Api\BrandResource;
use App\Http\Resources\Api\MealResource;
use App\Http\Resources\Api\SliderMealResource;
use App\Traits\ApiResponse;
use Illuminate\Http\JsonResponse;

class MealBrandController extends Controller
{
    use ApiResponse;

    public function brands(GetBrandsAction $action): JsonResponse
    {
        return $this->success(BrandResource::collection($action->execute()), 'Brands retrieved successfully');
    }

    public function slider(GetMealSliderAction $action): JsonResponse
    {
        return $this->success(SliderMealResource::collection($action->execute()), 'Slider meals retrieved successfully');
    }

    public function bestSells(GetBestSellsAction $action): JsonResponse
    {
        return $this->success(MealResource::collection($action->execute()), 'Best sells retrieved successfully');
    }

    public function hot(GetHotMealsAction $action): JsonResponse
    {
        return $this->success(MealResource::collection($action->execute()), 'Hot meals retrieved successfully');
    }
}
