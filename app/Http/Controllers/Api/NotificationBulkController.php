<?php

namespace App\Http\Controllers\Api;

use App\Action\Api\ClearAllNotificationsAction;
use App\Action\Api\DeleteMultipleNotificationsAction;
use App\Action\Api\GetNotificationStatsAction;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\ClearAllNotificationsRequest;
use App\Http\Requests\Api\DeleteMultipleNotificationsRequest;
use App\Http\Resources\Api\NotificationStatsResource;
use App\Traits\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class NotificationBulkController extends Controller
{
    use ApiResponse;

    public function stats(Request $request, GetNotificationStatsAction $action): JsonResponse
    {
        return $this->success(new NotificationStatsResource($action->execute($request->user())), 'Stats retrieved successfully');
    }

    public function destroyMultiple(DeleteMultipleNotificationsRequest $request, DeleteMultipleNotificationsAction $action): JsonResponse
    {
        $count = $action->execute($request->user(), $request->ids);

        return $this->success(['deleted_count' => $count], "{$count} notifications deleted successfully");
    }

    public function clearAll(ClearAllNotificationsRequest $request, ClearAllNotificationsAction $action): JsonResponse
    {
        $result = $action->execute($request->user(), $request->type ?? 'all');

        return $this->success(['cleared_count' => $result['count']], $result['message']);
    }
}
