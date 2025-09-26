<?php

namespace App\Http\Controllers\Api\Notification;

use App\Http\Controllers\Controller;
use App\Http\Resources\Api\Notification\NotificationResource;
use App\Http\Requests\Api\Notification\NotificationRequest;

class NotificationController extends Controller
{
    /**
     *  returns the notifications
     */
    public function index()
    {
        $notifications = auth('user')->user()
            ->notifications()
            ->whereNull('read_at')
            ->latest()
            ->paginate(config('app.pagination_api'));

        return NotificationResource::collection($notifications)
            ->additional(['status' => true, 'message' =>  __('messages.api.notification.notification_list')]);
    }

    /**
     * Clear All (delete) notifications.
     */
    public function clearAll()
    {
        auth('user')->user()->notifications()->delete();

        return response()->json([
            'status' => true,
            'message' => __('messages.api.notification.clear_all'),
        ]);
    }

    /**
     * Clear Single (delete) notifications.
     */
    public function clear(NotificationRequest $request)
    {
        auth('user')->user()->notifications()->whereKey($request->id)->delete();

        return response()->json([
            'status' => true,
            'message' => __('messages.api.notification.clear_single')
        ]);
    }

    /**
     * Mark all notifications as read.
     */
    public function readAll()
    {
        auth('user')->user()->notifications()->update(['read_at' => now()]);

        return response()->json([
            'status' => true,
            'message' => __('messages.api.notification.all_mark_as_read')
        ]);
    }

    /**
     * Mark single notifications as read.
     */
    public function read(NotificationRequest $request)
    {
        auth('user')->user()->notifications()->whereKey($request->id)->update(['read_at' => now()]);

        return response()->json([
            'status' => true,
            'message' => __('messages.api.notification.single_mark_as_read')
        ]);
    }
}
