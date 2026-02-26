<?php
require_once __DIR__.'/../models/OrderModel.php';

class OrderController {
    private $order_model;

    public function __construct() {
        global $pdo;
        $this->order_model = new OrderModel($pdo);
    }

    /**
     * Возвращает список всех заказов
     */
    public function getAllOrders() {
        return $this->order_model->getAllOrders();
    }

    /**
     * Создает новый заказ
     *
     * @param array $data массив данных заказа
     * @return mixed возвращает ID созданного заказа или false в случае ошибки
     */
    public function createOrder($data) {
        extract($data);
        return $this->order_model->createOrder($customer_id, $due_date, $amount);
    }

    /**
     * Обновляет существующий заказ
     *
     * @param integer $id идентификатор заказа
     * @param array $data массив новых данных заказа
     * @return boolean true в случае успешного обновления, иначе false
     */
    public function updateOrder($id, $data) {
        extract($data);
        return $this->order_model->updateOrder($id, $customer_id, $due_date, $amount);
    }

    /**
     * Удаляет заказ по указанному идентификатору
     *
     * @param integer $id идентификатор заказа
     * @return boolean true в случае успешного удаления, иначе false
     */
    public function deleteOrder($id) {
        return $this->order_model->deleteOrder($id);
    }

    /**
     * Показывает форму редактирования заказа
     *
     * @param integer $id идентификатор заказа
     * @return void выводит представление формы редактирования
     */
    public function showEditForm($id) {
        $order = $this->order_model->getOrderById($id);
        if ($order) {
            include __DIR__.'/../views/order_edit_form.php';
        } else {
            echo "Заказ не найден.";
        }
    }

    /**
     * Получает детали заказа по его идентификатору
     *
     * @param integer $id идентификатор заказа
     * @return array|false возвращает ассоциативный массив деталей заказа или false в случае ошибки
     */
    public function getOrderDetails($id) {
        return $this->order_model->getOrderById($id);
    }
}