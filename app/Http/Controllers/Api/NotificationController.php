<?php

namespace App\Http\Controllers\Api;

use App\Action\Api\GetNotificationsAction;
use App\Action\Api\GetNotificationsWithResourcesAction;
use App\Http\Controllers\Controller;
use App\Http\Resources\Api\NotificationResource;
use App\Traits\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    use ApiResponse;

    public function index(Request $request, GetNotificationsAction $action): JsonResponse
    {
        $result = $action->execute($request->user(), $request->all());

        return $this->success(
            [
                'notifications' => NotificationResource::collection($result['notifications']),
                'unread_count' => $result['unread_count'],
                'total_count' => $result['total_count'],
                'pagination' => $result['pagination'],
            ],
            'Notifications retrieved successfully'
        );
    }

    public function indexWithResources(Request $request, GetNotificationsWithResourcesAction $action): JsonResponse
    {
        $result = $action->execute($request->user(), $request->all());

        return $this->success(
            [
                'notifications' => $result['notifications'],
                'unread_count' => $result['unread_count'],
                'total_count' => $result['total_count'],
                'pagination' => $result['pagination'],
            ],
            'Notifications retrieved successfully'
        );
    }

    public function show(Request $request, string $id): JsonResponse
    {
        $notification = $request->user()->notifications()->findOrFail($id);

        if (!$notification->read_at) {
            $notification->markAsRead();
        }

        return $this->success(new NotificationResource($notification, true), 'Notification retrieved successfully');
    }

    public function destroy(Request $request, string $id): JsonResponse
    {
        $request->user()->notifications()->findOrFail($id)->delete();

        return $this->success(null, 'Notification deleted successfully');
    }

    public function byType(Request $request, string $type, GetNotificationsAction $action): JsonResponse
    {
        $filters = array_merge($request->all(), ['type' => $type]);
        $result = $action->execute($request->user(), $filters);

        return $this->success(
            [
                'type' => $type,
                'notifications' => NotificationResource::collection($result['notifications']),
                'total' => $result['total_count'],
                'unread' => $result['unread_count'],
            ],
            'Notifications retrieved successfully'
        );
    }
}
