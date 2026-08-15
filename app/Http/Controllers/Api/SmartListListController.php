<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\SmartList;
use App\Traits\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class SmartListListController extends Controller
{
    use ApiResponse;

    public function index(): JsonResponse
    {
        return $this->success(SmartList::all(), 'Smart List Lists retrieved successfully');
    }

    public function show(SmartList $smartList): JsonResponse
    {
        if ($smartList->user_id !== request()->user()->id) {
            abort(403, 'Unauthorized');
        }

        return $this->success($smartList, 'Smart List retrieved successfully');
    }

    public function store(Request $request): JsonResponse
    {
        $smartList = SmartList::create([
            'user_id' => request()->user()->id,
            'name' => $request->name,
            'description' => $request->description,
            'is_active' => $request->is_active,
            'is_public' => $request->is_public,
            'is_deleted' => $request->is_deleted,
            'is_archived' => $request->is_archived,
            'is_pinned' => $request->is_pinned,
            'is_favorite' => $request->is_favorite,
        ]);

        return $this->success($smartList, 'Smart List created successfully', 201);
    }

    public function update(Request $request, SmartList $smartList): JsonResponse
    {
        if ($smartList->user_id !== request()->user()->id) {
            abort(403, 'Unauthorized');
        }

        $smartList->update($request->all());

        return $this->success($smartList, 'Smart List updated successfully');
    }

    public function destroy(SmartList $smartList): JsonResponse
    {
        if ($smartList->user_id !== request()->user()->id) {
            abort(403, 'Unauthorized');
        }

        $smartList->delete();

        return $this->success(null, 'Smart List deleted successfully');
    }
}
