<?php
require_once __DIR__.'/../config.php';
require_once __DIR__.'/../models/OrderModel.php';

$order_model = new OrderModel($pdo);

// Тестируем создание заказа
$new_order = $order_model->createOrder(1, '2025-12-31', 5000.00);
assert(is_numeric($new_order), 'ID заказа должен быть численным значением');

// Тестируем обновление заказа
$updated_order = $order_model->updateOrder($new_order, 2, '2026-01-31', 6000.00);
assert($updated_order > 0, 'Запись должна быть обновлена');

// Тестируем получение списка заказов
$all_orders = $order_model->getAllOrders();
assert(count($all_orders) >= 1, 'Список заказов должен содержать хотя бы одну запись');

// Тестируем удаление заказа
$deleted_order = $order_model->deleteOrder($new_order);
assert($deleted_order > 0, 'Запись должна быть удалена');

echo "Все тесты пройдены успешно.";