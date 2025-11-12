<?php
namespace App\Models;

use App\Database\Database;

class AutoModel {
    private const NOMBRE_CLASE = AutoModel::class;
    
    public $Id;
    public $Marca;
    public $Modelo;
    public $Anio;
    public $Color;

    
    protected $db;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    public function obtenerTodos() {
        $stmt = $this->db->prepare("SELECT * FROM autos");
        $stmt->execute();
        return $stmt->fetchAll(\PDO::FETCH_CLASS, self::NOMBRE_CLASE);
    }

    public function obtenerPorId($id) {
        $stmt = $this->db->prepare("SELECT * FROM autos WHERE Id = :id");
        $stmt->execute(['id' => $id]);
        return $stmt->fetchObject(self::NOMBRE_CLASE);
    }

    public function agregar($data) {
        $stmt = $this->db->prepare("INSERT INTO autos (Marca, Modelo, Anio, Color,) VALUES (:marca, :modelo, :anio, :color)");
        return $stmt->execute([
            'marca' => $data['marca'],
            'modelo' => $data['modelo'],
            'anio' => $data['anio'],
            'color' => $data['color'],
        ]);
    }

    public function actualizar($id, $data) {
        $stmt = $this->db->prepare("UPDATE autos SET Marca = :marca, Modelo = :modelo,  Anio = :anio, Color = :color, WHERE id = :id");
        return $stmt->execute([
            'id' => $id,
            'marca' => $data['marca'],
            'modelo' => $data['modelo'],
            'anio' => $data['anio'],
            'color' => $data['color'],
        ]);
    }

    public function eliminar($id) {
        $stmt = $this->db->prepare("DELETE FROM autos WHERE id = :id");
        return $stmt->execute(['id' => $id]);
    }
}
