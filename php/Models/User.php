<?php
    require_once __DIR__ . "/Connection.php";

    function creadentialsMatch($username, $password) {
        $conn = getConnection();
        
    }

    function getUserRole($username) {
        $conn = getConnection();
    }

    function emailExists($email) {
        $conn = getConnection();
    }

    function registerUser($first_name, $last_name, $email, $password, $role) {
        $conn = getConnection();
    }
?>