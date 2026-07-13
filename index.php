<?php 
require_once __DIR__ . '/vendor/autoload.php';
use App\Controllers\ProductController;
use App\Core\Route;

$ctrl = new ProductController();

Route::get('/products',         fn(): mixed        => print_r($ctrl->index()));
Route::put('/products/{id}',    fn(string $id): mixed => print_r($ctrl->update((int) $id, $_POST)));
Route::delete('/products/{id}', fn(string $id): mixed => print_r($ctrl->destroy((int) $id)));

Route::get('/products/create',         fn(): mixed        => print_r($ctrl->create()));
Route::post('/products/store',        fn(): mixed        => print_r($ctrl->store($_POST)));


    // [
    //     "GET" => [
    //         "products"=> Controller:index,
    //         "products/{id}"=> Controller:show($id),
    //         "products/create"=>Controller:create()
    //     ],
    //     "PUT" => [
    //         "products/{id}"=> Controller:update($id),
    //     ],
    //     "POST" => [
    //         "products/{id}"=> Controller:store($id),
    //     ],
    //     .....
    // ]
Route::dispatch();

?>
