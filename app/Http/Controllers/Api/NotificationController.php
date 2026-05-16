<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Http\Resources\NotificationResource;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    public function index(Request $request)
    {
        $notifications = auth()->user()
            ->notifications()
            ->latest()
            ->paginate($request->paginate ?? 10);

        $resource = NotificationResource::collection($notifications)
            ->response()
            ->getData(true);

        return responseSuccess([
            'notifications' => $resource['data'],
            'meta'          => $resource['meta'],
            'links'         => $resource['links'],
        ], 'all notifications');
    }

    public function markAsRead($id)
    {
        auth()->user()
            ->notifications()
            ->where('id', $id)
            ->update(['read_at' => now()]);

        return responseSuccess([], 'notification marked as read');
    }
}
