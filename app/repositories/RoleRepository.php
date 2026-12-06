<?php

namespace app\repositories;

use PDO;

class RoleRepository
{
    private $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function getRoleByLibelle($libelle)
    {
        $query = "SELECT * FROM role WHERE libelle = ?";

        $stmt = $this->pdo->prepare($query);
        $stmt->execute([(string)$libelle]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}