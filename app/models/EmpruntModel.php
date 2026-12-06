<?php

namespace app\models;
use PDO;

class EmpruntModel {
    private $db;

    public function __construct($db)
    {
        $this->db = $db;
    }

    public function findAll() {
        $query = "SELECT * FROM v_emprunts";

        $stmt = $this->db->prepare($query);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function findByUtilisateurId($utilisateurId) {
        $query = "SELECT * FROM v_emprunts WHERE utilisateur_id = ?";

        $stmt = $this->db->prepare($query);
        $stmt->execute([$utilisateurId]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function findByIdLivre($idLivre) {
        $query = "SELECT * FROM v_emprunts WHERE livre_id = ?";

        $stmt = $this->db->prepare($query);
        $stmt->execute([$idLivre]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function findById($id) {
        $query = "SELECT * FROM v_emprunts WHERE id = ?";

        $stmt = $this->db->prepare($query);
        $stmt->execute([$id]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function insert($data) {
        $query = "INSERT INTO emprunt (utilisateur_id, livre_id, date_emprunt, date_retour_prevue) VALUES (?, ?, ?, ?)";

        $stmt = $this->db->prepare($query);

        return $stmt->execute([$data['utilisateur_id'], $data['livre_id'], $data['date_emprunt'], $data['date_retour_prevue']]);
    }

    public function updateRetour($data) {
        $query = "UPDATE emprunt SET date_retour = ? WHERE id = ?";

        $stmt = $this->db->prepare($query);

        return $stmt->execute([$data['date_retour'], $data['id']]);
    }
}