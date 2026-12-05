<?php

namespace app\models;
use PDO;

class HistoriqueSuppressionModel {
    private $db;

    public function __construct($db)
    {
        $this->db = $db;
    }
}