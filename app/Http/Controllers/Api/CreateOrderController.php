<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Traits\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CreateOrderController extends Controller
{
    use ApiResponse;

    public function createAnOrder(Request $request): JsonResponse
    {
        return $this->success(['queued' => true], 'Order created successfully');
    }
}