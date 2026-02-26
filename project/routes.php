<?php
require_once __DIR__.'/config.php';
require_once __DIR__.'/controllers/ProductController.php';
require_once __DIR__.'/controllers/OrderController.php';
require_once __DIR__.'/controllers/MaterialController.php';

// Определение маршрута для страниц
$routes = [
    '/' => 'home',
    '/products' => 'products',
    '/orders' => 'orders',
    '/materials' => 'materials',
];

// Проверка текущего адреса и перенаправление на нужный контроллер
$url = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

if (array_key_exists($url, $routes)) {
    switch ($routes[$url]) {
        case 'home': require_once __DIR__.'/views/index.html'; break;
        case 'products': require_once __DIR__.'/views/products.html'; break;
        case 'orders': require_once __DIR__.'/views/orders.html'; break;
        case 'materials': require_once __DIR__.'/views/materials.html'; break;
    }
} else {
    http_response_code(404);
    echo "<h1>Страница не найдена!</h1>";
}