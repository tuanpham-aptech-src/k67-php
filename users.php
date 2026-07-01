<?php
require_once __DIR__ . '/vendor/autoload.php';

use App\Controllers\UserController;

$userController = new UserController();

$userController->index();



// BTVN: Thực hiện routing cho phần xem chi tiết users