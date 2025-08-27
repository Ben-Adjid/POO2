<?php
require_once 'Database.php';

class Voiture {
    private $conn;
    
    public function __construct() {
        $db = new Database();
        $this->conn = $db->connect();
    }
    
    public function create($matricule, $couleur, $numcartegrise, $annee, $modele_id) {
        $sql = "INSERT INTO voiture (matricule, couleur, numcartegrise, annee, modele_id) 
                VALUES (:matricule, :couleur, :numcartegrise, :annee, :modele_id)";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([
            'matricule' => $matricule,
            'couleur' => $couleur,
            'numcartegrise' => $numcartegrise,
            'annee' => $annee,
            'modele_id' => $modele_id
        ]);
    }
    
    public function readAll() {
        $sql = "SELECT v.id, v.matricule, v.couleur, numcartegrise, v.annee, 
                       m.libelle AS modele, mr.libelle AS marque
                FROM voiture v
                JOIN modele m ON v.modele_id = m.id
                JOIN marque mr ON m.marque_id = mr.id";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll();
    }
    
    public function readById($id) {
        $sql = "SELECT v.id, v.matricule, v.couleur, v.numcartegrise, v.annee, 
                       v.modele_id, m.libelle AS modele, m.marque_id, mr.libelle AS marque
                FROM voiture v
                JOIN modele m ON v.modele_id = m.id
                JOIN marque mr ON m.marque_id = mr.id
                WHERE v.id = :id";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute(['id' => $id]);
        return $stmt->fetch();
    }
    
    public function update($id, $matricule, $couleur, $numcartegrise, $annee, $modele_id) {
        $sql = "UPDATE voiture 
                SET matricule = :matricule, 
                    couleur = :couleur, 
                    numcartegrise = :numcartegrise, 
                    annee = :annee, 
                    modele_id = :modele_id 
                WHERE id = :id";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([
            'id' => $id,
            'matricule' => $matricule,
            'couleur' => $couleur,
            'numcartegrise' => $numcartegrise,
            'annee' => $annee,
            'modele_id' => $modele_id
        ]);
    }
    
    public function delete($id) {
        $sql = "DELETE FROM voiture WHERE id = :id";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute(['id' => $id]);
    }
}