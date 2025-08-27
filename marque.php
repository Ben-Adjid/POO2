<?php
require_once 'Database.php';

class Marque {
    private $conn;
    
    public function __construct() {
        $db = new Database();
        $this->conn = $db->connect();
    }
    
    public function create($libelle) {
        $sql = "INSERT INTO marque (libelle) VALUES (:libelle)";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute(['libelle' => $libelle]);
    }
    
    public function readAll() {
        $sql = "SELECT * FROM marque ORDER BY libelle";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll();
    }
    
    public function readById($id) {
        $sql = "SELECT * FROM marque WHERE id = :id";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute(['id' => $id]);
        return $stmt->fetch();
    }
    
    public function update($id, $libelle) {
        $sql = "UPDATE marque SET libelle = :libelle WHERE id = :id";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([
            'id' => $id,
            'libelle' => $libelle
        ]);
    }
    
    public function delete($id) {
        $sql = "DELETE FROM marque WHERE id = :id";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute(['id' => $id]);
    }
}