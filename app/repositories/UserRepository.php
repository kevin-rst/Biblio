<?php

namespace app\repositories;

use PDO;

class UserRepository
{
    private $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function getUserById($id)
    {
        $query = "SELECT * FROM utilisateur WHERE id = ? LIMIT 1";

        $stmt = $this->pdo->prepare($query);
        $stmt->execute([(int)$id]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function emailExists($email)
    {
        $query = "SELECT 1 FROM utilisateur WHERE email = ? LIMIT 1";

        $stmt = $this->pdo->prepare($query);
        $stmt->execute([(string)$email]);

        return (bool)$stmt->fetchColumn();
    }

    public function create($nom, $email, $hash, $role)
    {
        $date = date('Y-m-d'); // Get the current date in 'YYYY-MM-DD' format
        $query = "INSERT INTO utilisateur (nom, email, mot_de_passe, date_arrivee, role_id) VALUES (?, ?, ?, ?, ?)";

        $stmt = $this->pdo->prepare($query);
        $stmt->execute([$nom, $email, $hash, $date, $role]);
        
        return $this->pdo->lastInsertId();
    }

    public function getUser($nom)
    {
        $query = "SELECT * FROM utilisateur WHERE nom = ? LIMIT 1";

        $stmt = $this->pdo->prepare($query);
        $stmt->execute([(string)$nom]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function getUserByEmail($email)
    {
        $query = "SELECT * FROM utilisateur WHERE email = ? LIMIT 1";

        $stmt = $this->pdo->prepare($query);
        $stmt->execute([(string)$email]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function updatePassword($email, $newPasswordHash)
    {
        $query = "UPDATE utilisateur SET mot_de_passe = ? WHERE email = ?";

        $stmt = $this->pdo->prepare($query);
        return $stmt->execute([$newPasswordHash, (string)$email]);
    }
}