<?php

require_once __DIR__ . "/../models/Admin.php";

class AdminController{
    public function login($username, $password){
        $controller = new Admin();
        $user = $controller->findByUsername($username);

        if($user && password_verify($password, $user["password"])){
            $_SESSION["user_id"] = $user["user_id"];
            $_SESSION["username"] = $user["username"];
            header("location: index.php?action=dashboard");
            exit;
        } else {
            header("location: index.php?action=admin");
            exit;
        }
    }
}