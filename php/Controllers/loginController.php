<?php 

require __DIR__ . "/../Models/User.php";

session_start();
$_SESSION['globalErrMsg'] = "";

if ($_SERVER['REQUEST_METHOD'] === "POST") {
	$user_mail = $_POST['user_mail'] ?? "";
	$user_password = $_POST['user_password'] ?? "";
	$_SESSION['user_mail'] = $user_mail;

	$isValidUser = creadentialsMatch($user_mail, $user_password);
	if ($isValidUser) {
		header("Location: ../Views/dashboard.php");
	}
	else {
		$_SESSION['globalErrMsg'] = "Email or password does not match";
		header("Location: IndexController.php");
	}
}
else {
	$_SESSION['globalErrMsg'] = "Something went wrong";
	header("Location: IndexController.php");
}
exit;
?>