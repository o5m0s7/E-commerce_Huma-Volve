<?php

namespace App\Http\Controllers\Api;

use App\Action\Api\MarkAllNotificationsAsReadAction;
use App\Action\Api\ToggleNotificationReadStatusAction;
use App\Http\Controllers\Controller;
use App\Http\Resources\Api\NotificationResource;
use App\Traits\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class NotificationStatusController extends Controller
{
    use ApiResponse;

    public function markAsRead(Request $request, string $id, ToggleNotificationReadStatusAction $action): JsonResponse
    {
        $notification = $action->markAsRead($request->user(), $id);

        return $this->success(new NotificationResource($notification), 'Notification marked as read');
    }

    public function markAsUnread(Request $request, string $id, ToggleNotificationReadStatusAction $action): JsonResponse
    {
        $notification = $action->markAsUnread($request->user(), $id);

        return $this->success(new NotificationResource($notification), 'Notification marked as unread');
    }

    public function markAllAsRead(Request $request, MarkAllNotificationsAsReadAction $action): JsonResponse
    {
        $count = $action->execute($request->user());

        return $this->success(['marked_count' => $count], "{$count} notifications marked as read");
    }

    public function unreadCount(Request $request): JsonResponse
    {
        $count = $request->user()->unreadNotifications()->count();

        return $this->success(['count' => $count, 'has_unread' => $count > 0], 'Unread count retrieved successfully');
    }

    public function recent(Request $request): JsonResponse
    {
        $notifications = $request->user()->notifications()
            ->where('created_at', '>=', now()->subDay())
            ->orderBy('created_at', 'desc')
            ->take(10)
            ->get();

        return $this->success(
            [
                'notifications' => NotificationResource::collection($notifications),
                'total_recent' => $notifications->count(),
                'unread_recent' => $notifications->whereNull('read_at')->count(),
            ],
            'Recent notifications retrieved successfully'
        );
    }
}
