<?php

namespace app\models;
use PDO;

class UtilisateurModel {
    private $db;

    public function __construct($db)
    {
        $this->db = $db;
    }

    public function findById($id) 
    {
        $query = "SELECT * FROM utilisateur WHERE id = ?";

        $stmt = $this->db->prepare($query);
        $stmt->execute([$id]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function updateProfil($values) 
    {
        $query = "UPDATE utilisateur SET nom = ?, email = ? WHERE id = ?";

        $stmt = $this->db->prepare($query);
        return $stmt->execute([$values['nom'], $values['email'], $values['id']]);
    }

    public function emailExists($email) 
    {
        $query = "SELECT 1 FROM utilisateur WHERE email = ? LIMIT 1";

        $stmt = $this->db->prepare($query);
        $stmt->execute([$email]);

        return $stmt->fetchColumn() !== false;
    
    }

    public function updatePassword($id, $newPassword) 
    {
        $query = "UPDATE utilisateur SET mot_de_passe = ? WHERE id = ?";

        $stmt = $this->db->prepare($query);
        return $stmt->execute([$newPassword, $id]);
    }
}