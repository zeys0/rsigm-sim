<?php

namespace App\Http\Controllers;

use App\Services\NotificationService;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    public function insert(Request $request, NotificationService $notificationService)
    {
        return $notificationService->insert($request);
    }

    public function read(Request $request, NotificationService $notificationService)
    {
        return $notificationService->read($request->id);
    }

    public function get(Request $request, NotificationService $notificationService)
    {
        $data = $notificationService->get($request->id);

        return response()->json($data);
    }

    public function getMyNotification(NotificationService $notificationService)
    {
        $data = $notificationService->getAll();

        return response()->json($data);
    }

    public function getNotification(NotificationService $notificationService)
    {
        $data = $notificationService->getRenderedNotification();

        return response()->json($data);
    }


}
