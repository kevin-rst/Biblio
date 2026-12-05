<?php

namespace app\models;
use PDO;

class NotificationModel {
    private $db;

    public function __construct($db)
    {
        $this->db = $db;
    }
}