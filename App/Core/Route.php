<?php
// App/Core/Route.php
namespace App\Core;

class Route
{
    /** @var array<string, array<string, callable>>  method → (path → callback) */
    private static array $routes = [];
    
    // Đăng ký route
    public static function add(string $method, string $path, callable $callback): void
    {
        self::$routes[$method][$path] = $callback;
    }

    // 4 shortcut cho HTTP method thường dùng
    public static function get(string $path, callable $cb): void
    {
        self::add('GET',    $path, $cb);
    }
    public static function post(string $path, callable $cb): void
    {
        self::add('POST',   $path, $cb);
    }
    public static function put(string $path, callable $cb): void
    {
        self::add('PUT',    $path, $cb);
    }
    public static function delete(string $path, callable $cb): void
    {
        self::add('DELETE', $path, $cb);
    }

    // Chạy: đọc URL hiện tại, tìm route khớp và gọi callback
    public static function dispatch(): void
    {
        $method = $_SERVER['REQUEST_METHOD'];
        $uri    = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
        $routes = self::$routes[$method] ?? [];

        foreach ($routes as $path => $callback) {
            // Đổi /products/{id} → regex #^/products/([^/]+)$#
            $pattern = '#^' . preg_replace('#\{[^/]+\}#', '([^/]+)', $path) . '$#';

            if (preg_match($pattern, $uri, $matches)) {
                array_shift($matches);              // bỏ phần match toàn bộ
                call_user_func_array($callback, $matches);
                return;
            }
        }

        http_response_code(404);
        echo '404 — Not Found';
    }
}
