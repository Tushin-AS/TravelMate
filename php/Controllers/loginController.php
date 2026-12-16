<?php 

require "../Models/User.php";

session_start();
$_SESSION['usernameErrMsg'] = "";
$_SESSION['passwordErrMsg'] = "";
$_SESSION['globalErrMsg'] = "";

if ($_SERVER['REQUEST_METHOD'] === "POST") {
	$username = htmlspecialchars($_POST['username']);
	$password = htmlspecialchars($_POST['password']);
	$_SESSION['username'] = $username;
	$_SESSION['password'] = $password;

	if (empty($username) && empty($password)) {
		$_SESSION['globalErrMsg'] = "Please fill up the username and password properly";
		header("Location: LoginIndexController.php");
	}
	elseif (empty($username)) {
		$_SESSION['usernameErrMsg'] = "Please fill up the username properly";
		header("Location: LoginIndexController.php");
	}
	elseif (empty($password)) {
		$_SESSION['passwordErrMsg'] = "Please fill up the password properly";
		header("Location: LoginIndexController.php");
	}
	else {
		$isValidUser = creadentialsMatch($username, $password);
		if ($isValidUser) {
			$_SESSION['username'] = $username;
			header("Location: ../views/dashboard.php");
		}
		else {
			$_SESSION['globalErrMsg'] = "Username or password does not match";
			header("Location: LoginIndexController.php");
		}
	}
}
else {
	$_SESSION['globalErrMsg'] = "Something went wrong";
	header("Location: LoginIndexController.php");
}
?>