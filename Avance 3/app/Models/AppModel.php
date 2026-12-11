<?php
abstract class AppModel
{
    protected PDO $db;

    public function __construct()
    {
        $this->db = Database::connect();
    }
}
