<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\Api\SpecialNoteResource;
use App\Models\SpecialNote;
use App\Traits\ApiResponse;
use Illuminate\Http\JsonResponse;

class SpecialNoteController extends Controller
{
    use ApiResponse;

    public function index(): JsonResponse
    {
        return $this->success(
            SpecialNoteResource::collection(SpecialNote::all()),
            'Special notes retrieved successfully'
        );
    }
}
