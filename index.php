<?php
require_once __DIR__ . '/app/controller/ProductController.php';


$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$method = $_SERVER['REQUEST_METHOD'];

if($uri === '/' && $method === 'GET') {
    echo "home page";
} elseif ($uri === '/products' && $method === 'POST') {
    echo "products saved";
    header('location: /products');
    exit;
} elseif ($uri === '/products' && $method === 'GET') {
    $controller = new ProductController();

    $data = $controller->index();
    
    require __DIR__ . '/views/products/index.php';

    echo "get products";
} elseif($uri === '/products/create' && $method === 'GET') {
    echo "create product";
} else {
    http_response_code(404);
    echo "404 NOT FOUND!";
}
?>