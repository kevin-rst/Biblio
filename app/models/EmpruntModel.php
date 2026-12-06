<?php

namespace app\models;
use PDO;

class EmpruntModel {
    private $db;

    public function __construct($db)
    {
        $this->db = $db;
    }

    public function findByIdLivre($idLivre) {
        $query = "SELECT * FROM v_emprunts WHERE livre_id = ?";

        $stmt = $this->db->prepare($query);
        $stmt->execute([$idLivre]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}