<?php
require_once 'Database.php';

class Modele {
    private $conn;
    
    public function __construct() {
        $db = new Database();
        $this->conn = $db->connect();
    }
    
    public function create($libelle, $marque_id) {
        $sql = "INSERT INTO modele (libelle, marque_id) VALUES (:libelle, :marque_id)";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([
            'libelle' => $libelle,
            'marque_id' => $marque_id
        ]);
    }
    
    public function readAll() {
        $sql = "SELECT m.id, m.libelle, m.marque_id, mr.libelle AS marque
                FROM modele m
                JOIN marque mr ON m.marque_id = mr.id";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll();
    }
    
    public function readById($id) {
        $sql = "SELECT m.id, m.libelle, m.marque_id, mr.libelle AS marque
                FROM modele m
                JOIN marque mr ON m.marque_id = mr.id
                WHERE m.id = :id";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute(['id' => $id]);
        return $stmt->fetch();
    }
    
    public function update($id, $libelle, $marque_id) {
        $sql = "UPDATE modele 
                SET libelle = :libelle, 
                    marque_id = :marque_id 
                WHERE id = :id";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([
            'id' => $id,
            'libelle' => $libelle,
            'marque_id' => $marque_id
        ]);
    }
    
    public function delete($id) {
        $sql = "DELETE FROM modele WHERE id = :id";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute(['id' => $id]);
    }
    
    public function getByMarque($marque_id) {
        $sql = "SELECT * FROM modele WHERE marque_id = :marque_id";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute(['marque_id' => $marque_id]);
        return $stmt->fetchAll();
    }
}