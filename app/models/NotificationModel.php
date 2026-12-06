<?php

namespace app\models;
use PDO;

class NotificationModel {
    private $db;

    public function __construct($db)
    {
        $this->db = $db;
    }

    public function insert($data) 
    {
        $query = "INSERT INTO notification (expediteur_id, recepteur_id, message) VALUES (?, ?, ?)";

        $stmt = $this->db->prepare($query);

        return $stmt->execute([$data['expediteur_id'], $data['recepteur_id'], $data['message']]);
    }

    public function findByRecepteurId($recepteurId) 
    {
        $query = "SELECT * FROM v_notifications WHERE recepteur_id = ? ORDER BY date_notification DESC";

        $stmt = $this->db->prepare($query);
        $stmt->execute([$recepteurId]);
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}