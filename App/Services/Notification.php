<?php
namespace App\Services;

class Notification{

    public function send(string $user_id):void
    {
        $mail = new Mailer();
        $mail->send($user_id);
    }
}