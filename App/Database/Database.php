<?php
namespace App\Database;

use PDO;
use PDOException;

class Database
{
    // dùng private để đảm bảo không đối tượng nào có thể chỉnh sửa $instance
    private static ?PDO $instance = null;

    // Method static — có thể gọi ở bất kỳ đâu qua Database::getConnection()
    public static function getConnection(): PDO
    {
        // kiểm tra đã có $intance được khởi tạo chưa.
        if (self::$instance === null) {
            // TH1 : Chưa có => khởi tạo và gán
            $host     = 'localhost';
            $port     = '3306';
            $dbname   = 'hello_php';
            $username = 'root';
            $password = 'admin';

            try {
                self::$instance = new PDO(
                    "mysql:host={$host};port={$port};dbname={$dbname}",
                    $username,
                    $password,
                );
                self::$instance->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
                self::$instance->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
                self::$instance->exec("SET NAMES 'utf8'");
            } catch (PDOException $e) {
                echo "Kết nối thất bại: " . $e->getMessage();
                exit();
            }
        }

        // TH2 : Đã có => trả ra và không làm gì nữa
        return self::$instance;
    }
}
