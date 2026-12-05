<?php

namespace app\models;
use PDO;

class EmpruntModel {
    private $db;

    public function __construct($db)
    {
        $this->db = $db;
    }
}