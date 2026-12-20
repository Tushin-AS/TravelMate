<?php
  function getConnection() {
    $servername = "localhost";
    $username = "root";
    $password = "tushin";
    $dbname = "travelmate";

    // Create connection
    $conn = mysqli_connect($servername, $username, $password, $dbname);

    // Check connection
    if (!$conn) {
      die("Connection failed: " . mysqli_connect_error());
    }
    return $conn;
  }
?>