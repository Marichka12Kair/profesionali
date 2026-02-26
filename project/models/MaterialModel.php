<?php
class MaterialModel {
    protected $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    /**
     * Получить список всех материалов
     */
    public function getAllMaterials() {
        $sql = "SELECT * FROM materials";
        return $this->pdo->query($sql)->fetchAll();
    }

    /**
     * Создать новый материал
     *
     * @param string $name наименование материала
     * @param float $quantity количество материала
     * @param float $unit_price цена единицы материала
     */
    public function createMaterial($name, $quantity, $unit_price) {
        $sql = "INSERT INTO materials (name, quantity, unit_price) VALUES (:name, :quantity, :unit_price)";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([':name' => $name, ':quantity' => $quantity, ':unit_price' => $unit_price]);
        return $this->pdo->lastInsertId();
    }

    /**
     * Изменить материал
     *
     * @param integer $id идентификатор материала
     * @param string $name новое название материала
     * @param float $quantity новое количество материала
     * @param float $unit_price новая цена материала
     */
    public function updateMaterial($id, $name, $quantity, $unit_price) {
        $sql = "UPDATE materials SET name=:name, quantity=:quantity, unit_price=:unit_price WHERE id=:id";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([':id' => $id, ':name' => $name, ':quantity' => $quantity, ':unit_price' => $unit_price]);
    }

    /**
     * Удалить материал
     *
     * @param integer $id идентификатор материала
     */
    public function deleteMaterial($id) {
        $sql = "DELETE FROM materials WHERE id=:id";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([':id' => $id]);
    }
}