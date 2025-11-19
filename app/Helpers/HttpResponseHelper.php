<?php

namespace App\Helpers;

class HttpResponseHelper
{
    public static function sendAlertResponse($type, $message)
    {
        session()->flash('alert-type', $type);
        session()->flash('alert-message', $message);
        return redirect()->back();
    }
}
