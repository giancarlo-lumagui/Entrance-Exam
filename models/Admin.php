<?php

require_once __DIR__ . "/../core/Model.php";

class Admin extends Model{
    public function findByUsername($username){
        $stmt = $this->db->prepare("SELECT user_id, username, password FROM users WHERE username = :username");
        $stmt->execute([":username" => $username]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}