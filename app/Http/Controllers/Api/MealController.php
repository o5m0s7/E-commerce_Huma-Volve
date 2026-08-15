<?php

namespace App\Http\Controllers\Api;

use App\Action\Api\CreateMealAction;
use App\Action\Api\DeleteMealAction;
use App\Action\Api\GetMealsAction;
use App\Action\Api\UpdateMealAction;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\StoreMealRequest;
use App\Http\Requests\Api\UpdateMealRequest;
use App\Http\Resources\Api\MealDetailResource;
use App\Http\Resources\Api\MealResource;
use App\Models\Meal;
use App\Traits\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class MealController extends Controller
{
    use ApiResponse;

    public function index(Request $request, GetMealsAction $action): JsonResponse
    {
        $result = $action->execute($request->all(), $request->user());
        return $this->success(MealResource::collection($result['meals']), 'Meals retrieved successfully');
    }

    public function store(StoreMealRequest $request, CreateMealAction $action): JsonResponse
    {
        $meal = $action->execute($request->validated());
        return $this->success(new MealResource($meal), 'Meal created successfully', 201);
    }

    public function show(string $id): JsonResponse
    {
        $meal = Meal::with(['category', 'subcategory', 'reviews'])->findOrFail($id);
        return $this->success(new MealDetailResource($meal), 'Meal retrieved successfully');
    }

    public function update(UpdateMealRequest $request, string $id, UpdateMealAction $action): JsonResponse
    {
        $meal = Meal::findOrFail($id);
        $action->execute($meal, $request->validated());
        return $this->success(new MealResource($meal), 'Meal updated successfully');
    }

    public function destroy(string $id, DeleteMealAction $action): JsonResponse
    {
        $meal = Meal::findOrFail($id);
        $action->execute($meal);
        return $this->success(null, 'Meal deleted successfully');
    }
}
