<?php

namespace App\Services;

use App\Repositories\NotificationRepository;
use Carbon\Carbon;

class NotificationService
{
    const USER_GROUP_FARMASI = 21;

    private $notificationRepository;

    public function __construct(NotificationRepository $notificationRepository)
    {
        $this->notificationRepository = $notificationRepository;
    }

    public function get($id)
    {
        return $this->notificationRepository->get($id);
    }

    public function getAll()
    {
        return $this->notificationRepository->getAll();
    }

    public function getMyNotification()
    {
        return $this->notificationRepository->getMyNotification();
    }

    public function insert($request)
    {
        return $this->notificationRepository->insertNotif($request);
    }

    public function read($id)   
    {
        return $this->notificationRepository->readNotification($id);
    }

    public function checkNotification($log_id, $log_type)
    {
        return $this->notificationRepository->checkNotification($log_id, $log_type);
    }

    public function getRenderedNotification()
    {
        $data = $this->getMyNotification();
        $count = count($data);
        $lists = [];

        foreach ($data as $notif) {
            $lists[] = "<a href='". url($notif->url) ."'><div class='notif-icon notif-success'> <i class='fa fa-bell'></i></div><div class='notif-content'><span class='block'>$notif->title</span><span class='time'>" . str_limit($notif->deskripsi, 20) . "</span> <span class='time'>" . Carbon::parse($notif->created_at)->diffForHumans() . "</span></div></a>";
        }

        $result = [
            'count' => $count,
            'lists' => $lists
        ];

        return $result;
    }

    public function readBy($log_type, $log_id, NotificationRepository $notificationRepository)
    {
        return $notificationRepository->readBy($log_type, $log_id);
    }
}