<?php

require_once __DIR__ . "../../core/Model.php";

class Account extends Model{
    public function insertAccount($username, $password) {
        try {
            $stmt = $this->db->prepare("INSERT INTO users (username, password) VALUES (:username, :password)");
            $result = $stmt->execute([
                ":username" => $username, 
                ":password" => $password
            ]);
            
        if (!$result) {
            $errorInfo = $stmt->errorInfo();
            return ["success" => false, 
                    "message" => $errorInfo[2]];
        }

            
         return true;
        } catch (PDOException $e) {
        return ["success" => false, 
                "message" => $e->getMessage()];
    }
    }

    public function selectAllAccount(){
        try {
            $stmt = $this->db->query("SELECT user_id, username FROM users");

            if(!$stmt){
                $errorInfo = $this->db->errorInfo();
                return ["success" => false, 
                        "message" => $errorInfo[2]];
            }
            
            $result = $stmt->fetchAll(PDO::FETCH_ASSOC);

            return [
                "success" => true,
                "accounts" => $result
            ];

        } catch (PDOException $e) {
            return ["success" => false, 
                    "message" => $e->getMessage()]; 
        }
    }

    public function selectAccount($userId){
        try {
            $stmt = $this->db->prepare("SELECT user_id, username FROM users WHERE user_id = :user_id");
            $stmt->execute([":user_id" => $userId]);

            $result = $stmt->fetch(PDO::FETCH_ASSOC);

            if(!$result){
                return [
                    "success" => false,
                    "message" => "User not found"
                ];
            }

            return [
                "success" => true,
                "account" => $result
            ];

        } catch (PDOException $e) {
            return [
                "success" => false,
                "message" => $e->getMessage()
            ];
        }
    }

    public function updateAccount($username, $userId){
        try {
            $stmt = $this->db->prepare("UPDATE users SET username = :username WHERE user_id = :user_id");
            $stmt->execute([
                                    ":username" => $username, 
                                    ":user_id" => $userId
                                    ]);

            if($stmt->rowCount() > 0){
                return [
                    "success" => true,
                    "message" => "Account updated"
                ];
            } else {
                return [
                    "success" => false,
                    "message" => "No changes made"
                ];
            }

        } catch (PDOException $e) {
            return [
                "success" => false,
                "message" => $e->getMessage()
            ];
        }
    }

    public function deleteAccount($userId){
        try {
            $stmt = $this->db->prepare("DELETE FROM users WHERE user_id = :user_id");
            $stmt->execute([":user_id" => $userId]);

            if($stmt->rowCount() > 0){
                return [
                    "success" => true,
                    "message" => "Account deleted"
                ];
            } else {
                return [
                    "success" => false,
                    "message" => "No account found with that ID"
                ];
            }

        } catch (PDOException $e) {
            return [
                "success" => false,
                "message" => $e->getMessage()
            ];
        }
    }


}