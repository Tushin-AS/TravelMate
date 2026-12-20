<?php 

require "../Models/User.php";

session_start();
$_SESSION['usernameErrMsg'] = "";
$_SESSION['globalErrMsg'] = "";
$_SESSION['successMsg'] = "";

if ($_SERVER['REQUEST_METHOD'] === "POST") {
	$username = strtolower(trim(htmlspecialchars($_POST['user_mail'])));
	$_SESSION['username'] = $username;

	if (empty($username)) {
		$_SESSION['usernameErrMsg'] = "Email is required.";
		header("Location: forgetpasswordIndexController.php");
	}
	elseif (!preg_match('/^[^\s@]+@[^\s@]+\.[^\s@]+$/', $username)) {
		$_SESSION['usernameErrMsg'] = "Please enter a valid email address.";
		header("Location: forgetpasswordIndexController.php");
	}
	else {
		$isValidUser = emailExists($username);
		if ($isValidUser) {
			// Noman's Part - I have no idea......
		}

		// Same message whether the email exists or not
		$_SESSION['successMsg'] = "If this email is registered, a password reset link has been sent.";
		header("Location: forgetpasswordIndexController.php");
	}
}
else {
	$_SESSION['globalErrMsg'] = "Something went wrong";
	header("Location: forgetpasswordIndexController.php");
}
?>