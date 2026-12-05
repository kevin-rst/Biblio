<?php

namespace app\models;
use PDO;

class RoleModel {
    private $db;

    public function __construct($db)
    {
        $this->db = $db;
    }
}