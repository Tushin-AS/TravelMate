<?php 

require "php/Models/User.php";

session_start();
$_SESSION['MailErrMsg'] = "";
$_SESSION['PasswordErrMsg'] = "";
$_SESSION['globalErrMsg'] = "";

if ($_SERVER['REQUEST_METHOD'] === "POST") {
	$user_mail = htmlspecialchars($_POST['user_mail']);
	$user_password = htmlspecialchars($_POST['user_password']);
	$_SESSION['user_mail'] = $user_mail;
	$_SESSION['user_password'] = $user_password;

	if (empty($user_mail) && empty($user_password)) {
		$_SESSION['globalErrMsg'] = "Please fill up the email and password properly";
		header("Location: LoginIndexController.php");
	}
	elseif (empty($user_mail)) {
		$_SESSION['MailErrMsg'] = "Please fill up the email properly";
		header("Location: LoginIndexController.php");
	}
	elseif (empty($user_password)) {
		$_SESSION['PasswordErrMsg'] = "Please fill up the password properly";
		header("Location: LoginIndexController.php");
	}
	else {
		$isValidUser = creadentialsMatch($user_mail, $user_password);
		if ($isValidUser) {
			$_SESSION['user_mail'] = $user_mail;
			header("Location: ../views/dashboard.php");
		}
		else {
			$_SESSION['globalErrMsg'] = "Email or password does not match";
			header("Location: LoginIndexController.php");
		}
	}
}
else {
	$_SESSION['globalErrMsg'] = "Something went wrong";
	header("Location: LoginIndexController.php");
}
?>