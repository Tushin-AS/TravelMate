<?php 
    session_start();
    session_destroy();

    header("Location: ../Controllers/loginIndexController.php");
?>