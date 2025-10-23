<?php

require_once __DIR__ . '/../configs/Database.php';
session_start();

class Model{
    protected $db;

    public function __construct(){
        $this->db = Database::connect();
    }
}