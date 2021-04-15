<?php

namespace App\Repositories;

use App\Notification;

class NotificationRepository
{
    public function get($id)
    {
        return Notification::where('id', $id)->first();
    }

    public function getAll()
    {
        return Notification::where('to_id', Auth()->user()->id)->get();
    }

    public function getMyNotification($unread = true)
    {
        return ($unread) ?
            Notification::where('to_id', Auth()->user()->id)->where('status', 'Ready')->get() :
            Notification::where('to_id', Auth()->user()->id)->where('status', 'Done')->get();
    }

    public function insertNotif($request)
    {
        return Notification::create(
            [
                'from_id' => Auth()->user()->id,
                'to_id' => $request->to_id,
                'log_id' => $request->log_id,
                'log_type' => $request->log_type,
                'log_table' => $request->log_table,
                'title' => $request->title,
                'deskripsi' => $request->deskripsi,
                'url' => $request->url,
                'status' => 'Ready',
            ]
        );
    }

    public function readNotification($id)
    {
        return Notification::where('id', $id)->update(['status' => 'Done']);
    }

    public function checkNotification($log_id, $log_type)
    {
        return (Notification::where('log_id', $log_id)->where('log_type', $log_type)->count() > 0) ? true : false;
    }

    public function readBy($log_type, $log_id)
    {
        return Notification::where('log_type', $log_type)->where('log_id', $log_id)->update([
            'read_by' => Auth()->user()->id,
            'status' => 'Done'
        ]);
    }
}