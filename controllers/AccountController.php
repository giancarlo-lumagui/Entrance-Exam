<?php

require_once __DIR__ . "../../models/Account.php";

class AccountController{
    public function createAccount($username, $password){
        $model = new Account();
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
        $success = $model->insertAccount($username, $hashedPassword);
        
        return $success;
    }

    public function getAllAccount(){
            $model = new Account();
            $accounts = $model->selectAllAccount();

            if(!$accounts){
                return [
                    "success" => false,
                    "error" => $accounts["error"]
                ];
            }

            return [
                "success" => true,
                "accounts" => $accounts["accounts"]
            ];
    }

    public function getAccount($userId){
            $model = new Account();
            $account = $model->selectAccount($userId);

            if(!$account || (isset($account["success"]) && $account["success"] === false)){
                return [
                    "success" => false,
                    "error" => $account["error"] ?? "Account not found"
                ];
            }

            return [
                "success" => true,
                "account" => $account["account"]
            ];
    }

    public function editAccount($username, $userId){
        $model = new Account();
        return $model->updateAccount($username, $userId);
    }

    public function removeAccount($userId){
        $model = new Account(); 
        return $model->deleteAccount($userId);
    }
}