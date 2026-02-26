<?php
require_once 'config.php';
require_once 'models/ProductModel.php';

class ProductController {
    private $product_model;

    function __construct() {
        global $database;
        $this->product_model = new ProductModel($database);
    }

    // Обработчик GET-запроса на получение списка продуктов
    public function handleGetProducts() {
        header('Content-Type: application/json');
        echo json_encode($this->product_model->getAllProducts());
    }

    // Обработчик POST-запроса на создание нового продукта
    public function handleAddProduct() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405); // Method Not Allowed
            exit;
        }

        $rawData = file_get_contents('php://input');
        $data = json_decode($rawData, true);

        if (!$data || !isset($data['name']) || !isset($data['description'])) {
            http_response_code(400); // Bad Request
            echo json_encode(["error" => "Invalid input"]);
            exit;
        }

        try {
            $newProductId = $this->product_model->addProduct($data);
            http_response_code(201); // Created
            echo json_encode(["message" => "Product created successfully", "id" => $newProductId]);
        } catch(Exception $ex) {
            http_response_code(500); // Internal Server Error
            echo json_encode(["error" => $ex->getMessage()]);
        }
    }

    // Обработчик DELETE-запроса на удаление продукта
    public function handleDeleteProduct($id) {
        if ($_SERVER['REQUEST_METHOD'] !== 'DELETE') {
            http_response_code(405); // Method Not Allowed
            exit;
        }

        try {
            $this->product_model->deleteProduct($id);
            http_response_code(204); // No Content
        } catch(Exception $ex) {
            http_response_code(500); // Internal Server Error
            echo json_encode(["error" => $ex->getMessage()]);
        }
    }

    // Обработчик PUT-запроса на редактирование продукта
    public function handleEditProduct($id) {
        if ($_SERVER['REQUEST_METHOD'] !== 'PUT') {
            http_response_code(405); // Method Not Allowed
            exit;
        }

        $rawData = file_get_contents('php://input');
        $data = json_decode($rawData, true);

        if (!$data || empty($data)) {
            http_response_code(400); // Bad Request
            echo json_encode(["error" => "Invalid input"]);
            exit;
        }

        try {
            $this->product_model->editProduct($id, $data);
            http_response_code(200); // OK
            echo json_encode(["message" => "Product updated successfully"]);
        } catch(Exception $ex) {
            http_response_code(500); // Internal Server Error
            echo json_encode(["error" => $ex->getMessage()]);
        }
    }
}