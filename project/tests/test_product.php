<?php
require_once __DIR__.'/../config.php';
require_once __DIR__.'/../models/ProductModel.php';

$product_model = new ProductModel($pdo);

// Тестируем создание продукта
$new_product = $product_model->createProduct('Новый продукт', 100.50, 1);
assert(is_numeric($new_product), 'ID продукта должен быть численным значением');

// Тестируем обновление продукта
$updated_product = $product_model->updateProduct($new_product, 'Изменённое название', 150.00, 2);
assert($updated_product > 0, 'Запись должна быть обновлена');

// Тестируем получение списка продуктов
$all_products = $product_model->getAllProducts();
assert(count($all_products) >= 1, 'Список продуктов должен содержать хотя бы одну запись');

// Тестируем удаление продукта
$deleted_product = $product_model->deleteProduct($new_product);
assert($deleted_product > 0, 'Запись должна быть удалена');

echo "Все тесты пройдены успешно.";ы