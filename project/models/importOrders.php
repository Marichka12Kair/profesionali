<?php
require_once 'config.php';
require_once 'models/OrderModel.php';

$data = file_get_contents('orders.json');
$orders = json_decode($data, true);

foreach ($orders as $order) {
    $model = new OrderModel($database);
    $model->saveOrder($order);
}

echo "Импорт завершён!";