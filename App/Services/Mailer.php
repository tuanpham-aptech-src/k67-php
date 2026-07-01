<?php
namespace App\Services;

class Mailer{

    public function send(string $user_id):void
    {
        echo "Đã gửi mail cho user: {$user_id}";
    }
}