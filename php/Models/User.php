<?php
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
echo "Connected successfully";
?>

<?php 
function creadentialsMatch($username, $password) {
	if ($username === "admin" and $password === "admin") {
		return true;
	}
	return false;
}
?>