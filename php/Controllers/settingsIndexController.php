<?php
    $role = "";

    if (isset($_GET["role"])) {
        $role = $_GET["role"];
    }

    if ($role == "admin") {
        header("Location: ../Views/HTML/account_settings.php?role=admin");
    }
    else if ($role == "manager") {
        header("Location: ../Views/HTML/account_settings.php?role=manager");
    }
    else if ($role == "guide") {
        header("Location: ../Views/HTML/account_settings.php?role=guide");
    }
    else {
        header("Location: ../Views/HTML/account_settings.php");
    }

    exit;
?>