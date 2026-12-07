<?php

namespace app\models;
use PDO;

class LivreModel {
    private $db;

    public function __construct($db)
    {
        $this->db = $db;
    }

    public function findAll()
    {
        $query = "SELECT * FROM livre ORDER BY titre ASC";

        $stmt = $this->db->prepare($query);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function findById($id)
    {
        $query = "SELECT * FROM livre WHERE id = ?";

        $stmt = $this->db->prepare($query);
        $stmt->execute([$id]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function isDisponible($id)
    {
        $query = "SELECT COUNT(*) as count FROM emprunt WHERE livre_id = ? AND date_retour IS NULL 
            AND livre_id NOT IN (SELECT id FROM livre WHERE est_supprime = 1)";

        $stmt = $this->db->prepare($query);
        $stmt->execute([$id]);

        $result = $stmt->fetch(PDO::FETCH_ASSOC);

        return $result['count'] == 0;
    }

    public function findAllDisponibles()
    {
        $query = "SELECT * FROM livre WHERE est_supprime = 0 
            AND id NOT IN (SELECT livre_id FROM emprunt WHERE date_retour IS NULL) ORDER BY titre ASC";

        $stmt = $this->db->prepare($query);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function titreExists($titre)
    {
        $query = "SELECT 1 FROM livre WHERE titre = ? LIMIT 1";

        $stmt = $this->db->prepare($query);
        $stmt->execute([$titre]);

        return (bool)$stmt->fetchColumn();
    }

    public function insert($values)
    {
        $query = "INSERT INTO livre (titre, description, auteur, date_publication) VALUES (?, ?, ?, ?)";

        $stmt = $this->db->prepare($query);
        $stmt->execute([$values['titre'], $values['description'], $values['auteur'], $values['date_publication']]);

        return $this->db->lastInsertId();
    }

    public function update($values)
    {
        $query = "UPDATE livre SET titre = ?, description = ?, auteur = ?, date_publication = ? WHERE id = ?";

        $stmt = $this->db->prepare($query);
        return $stmt->execute([$values['titre'], $values['description'], $values['auteur'], $values['date_publication'], $values['id']]);
    }
}