<?php
require_once __DIR__.'/../models/MaterialModel.php';

class MaterialController {
    private $material_model;

    public function __construct() {
        global $pdo;
        $this->material_model = new MaterialModel($pdo);
    }

    public function getAllMaterials() {
        return $this->material_model->getAllMaterials();
    }

    public function createMaterial($data) {
        extract($data);
        return $this->material_model->createMaterial($name, $quantity, $unit_price);
    }

    public function updateMaterial($id, $data) {
        extract($data);
        return $this->material_model->updateMaterial($id, $name, $quantity, $unit_price);
    }

    public function deleteMaterial($id) {
        return $this->material_model->deleteMaterial($id);
    }
}