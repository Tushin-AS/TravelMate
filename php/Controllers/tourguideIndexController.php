<?php
    if (isset($_GET["from"]) && $_GET["from"] == "manager") {
        header("Location: ../Views/HTML/tourguide_dashboard.php?from=manager");
    } else {
        header("Location: ../Views/HTML/tourguide_dashboard.php");
    }

    exit;
?>