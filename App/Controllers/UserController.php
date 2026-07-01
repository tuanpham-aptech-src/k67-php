<?php
namespace App\Controllers;
// Controllers/ProductController.php — điều phối, KHÔNG viết SQL, KHÔNG in HTML
use App\Models\User;

class UserController
{
    // yêu cầu lấy toàn bộ danh sách product đang có
    public function index(): void 
    {
        $users = User::all();     // gọi Model
        include __DIR__."/../Views/users/index.php";
    }
}