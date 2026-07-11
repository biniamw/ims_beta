<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class NotificationController extends Controller
{
    

    public function unreadnotification()
    {
        return auth()->user()->unreadNotifications;
    }

    public function markAsRead($unreadid)
    {
        auth()->user()->unreadNotifications->find($unreadid)->markAsRead();
    }

    public function allMarkAsread()
    {
        auth()->user()->unreadNotifications->markAsRead();
    }

}
