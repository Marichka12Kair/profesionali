<?php
class ProductModel {
    protected $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    /**
     * Получить список всех продуктов
     */
    public function getAllProducts() {
        $sql = "SELECT * FROM products";
        return $this->pdo->query($sql)->fetchAll();
    }

    /**
     * Создать новый продукт
     *
     * @param string $name название продукта
     * @param float $cost стоимость продукта
     * @param int $category категория продукта
     */
    public function createProduct($name, $cost, $category) {
        $sql = "INSERT INTO products (name, cost, category_id) VALUES (:name, :cost, :category)";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([':name' => $name, ':cost' => $cost, ':category' => $category]);
        return $this->pdo->lastInsertId();
    }

    /**
     * Изменить продукт
     *
     * @param integer $id идентификатор продукта
     * @param string $name новое название продукта
     * @param float $cost новая цена продукта
     * @param int $category новая категория продукта
     */
    public function updateProduct($id, $name, $cost, $category) {
        $sql = "UPDATE products SET name=:name, cost=:cost, category_id=:category WHERE id=:id";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([':id' => $id, ':name' => $name, ':cost' => $cost, ':category' => $category]);
    }

    /**
     * Удалить продукт
     *
     * @param integer $id идентификатор продукта
     */
    public function deleteProduct($id) {
        $sql = "DELETE FROM products WHERE id=:id";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([':id' => $id]);
    }
}