<?php

namespace App\Http\Controllers\Api;

use App\Action\Api\GetFrequentlyOrderedMealsAction;
use App\Action\Api\GetMealRecommendationsAction;
use App\Action\Api\GetMoreToExploreAction;
use App\Action\Api\GetNewProductsAction;
use App\Action\Api\GetTodayDealsAction;
use App\Http\Controllers\Controller;
use App\Http\Resources\Api\FrequencyMealResource;
use App\Http\Resources\Api\MealResource;
use App\Http\Resources\Api\RecommendationMealResource;
use App\Services\FrequencyService;
use App\Traits\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class MealListingController extends Controller
{
    use ApiResponse;

    public function frequency(Request $request, GetFrequentlyOrderedMealsAction $action): JsonResponse
    {
        $meals = $action->execute($request->user(), $request->input('frequency_type', 'weekly'), $request->input('subcategory_id'));
        return $this->success(FrequencyMealResource::collection($meals), 'Frequency meals retrieved successfully');
    }

    public function moreToExplore(GetMoreToExploreAction $action): JsonResponse
    {
        return $this->success(MealResource::collection($action->execute()), 'More to explore retrieved successfully');
    }

    public function newProducts(GetNewProductsAction $action): JsonResponse
    {
        return $this->success(MealResource::collection($action->execute()), 'New products retrieved successfully');
    }

    public function today(GetTodayDealsAction $action): JsonResponse
    {
        return $this->success(MealResource::collection($action->execute()), 'Today\'s deals retrieved successfully');
    }

    public function recommendations(Request $request, GetMealRecommendationsAction $action): JsonResponse
    {
        return $this->success(RecommendationMealResource::collection($action->execute($request->input('limit', 10))), 'Meal recommendations retrieved successfully');
    }
}
