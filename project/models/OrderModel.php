<?php
class OrderModel {
    protected $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    /**
     * Получить список всех заказов
     */
    public function getAllOrders() {
        $sql = "SELECT * FROM orders";
        return $this->pdo->query($sql)->fetchAll();
    }

    /**
     * Создать новый заказ
     *
     * @param integer $customer_id идентификатор заказчика
     * @param date $due_date срок исполнения заказа
     * @param decimal $amount сумма заказа
     */
    public function createOrder($customer_id, $due_date, $amount) {
        $sql = "INSERT INTO orders (customer_id, due_date, amount) VALUES (:customer_id, :due_date, :amount)";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([':customer_id' => $customer_id, ':due_date' => $due_date, ':amount' => $amount]);
        return $this->pdo->lastInsertId();
    }

    /**
     * Изменить заказ
     *
     * @param integer $id идентификатор заказа
     * @param integer $customer_id новый заказчик
     * @param date $due_date новый срок исполнения
     * @param decimal $amount новая сумма заказа
     */
    public function updateOrder($id, $customer_id, $due_date, $amount) {
        $sql = "UPDATE orders SET customer_id=:customer_id, due_date=:due_date, amount=:amount WHERE id=:id";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([':id' => $id, ':customer_id' => $customer_id, ':due_date' => $due_date, ':amount' => $amount]);
    }

    /**
     * Удалить заказ
     *
     * @param integer $id идентификатор заказа
     */
    public function deleteOrder($id) {
        $sql = "DELETE FROM orders WHERE id=:id";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([':id' => $id]);
    }
}