<?php 

require "../Models/User.php";

session_start();
$_SESSION['currentPasswordErrMsg'] = "";
$_SESSION['newPasswordErrMsg'] = "";
$_SESSION['confirmPasswordErrMsg'] = "";
$_SESSION['globalErrMsg'] = "";
$_SESSION['successMsg'] = "";

if (!isset($_SESSION['username'])) {
	header("Location: LoginIndexController.php");
	exit;
}

if ($_SERVER['REQUEST_METHOD'] === "POST") {
	$current_password = htmlspecialchars($_POST['current_password']);
	$new_password = htmlspecialchars($_POST['new_password']);
	$confirm_password = htmlspecialchars($_POST['confirm_password']);

	$isValid = true;

	if (empty($current_password)) {
		$_SESSION['currentPasswordErrMsg'] = "Current password is required.";
		$isValid = false;
	}
	elseif (!creadentialsMatch($_SESSION['username'], $current_password)) {
		$_SESSION['currentPasswordErrMsg'] = "Current password is incorrect.";
		$isValid = false;
	}

	if (empty($new_password)) {
		$_SESSION['newPasswordErrMsg'] = "New password is required.";
		$isValid = false;
	}
	elseif (strlen($new_password) < 8) {
		$_SESSION['newPasswordErrMsg'] = "Password must be at least 8 characters long.";
		$isValid = false;
	}
	elseif (preg_match('/\s/', $new_password)) {
		$_SESSION['newPasswordErrMsg'] = "Password cannot have spaces.";
		$isValid = false;
	}
	elseif (!preg_match('/^[\x20-\x7E\x{00A0}-\x{FFFF}]+$/u', $new_password)) {
		$_SESSION['newPasswordErrMsg'] = "Password contains invalid characters.";
		$isValid = false;
	}
	elseif (!preg_match('/[A-Z]/', $new_password)) {
		$_SESSION['newPasswordErrMsg'] = "Password must contain at least one uppercase letter.";
		$isValid = false;
	}
	elseif (!preg_match('/[a-z]/', $new_password)) {
		$_SESSION['newPasswordErrMsg'] = "Password must contain at least one lowercase letter.";
		$isValid = false;
	}
	elseif (!preg_match('/\d/', $new_password)) {
		$_SESSION['newPasswordErrMsg'] = "Password must contain at least one digit.";
		$isValid = false;
	}
	elseif (!preg_match('/[!@#$%^&*(),.?":{}|<>]/', $new_password)) {
		$_SESSION['newPasswordErrMsg'] = "Password must contain at least one special character.";
		$isValid = false;
	}
	elseif ($new_password === $current_password) {
		$_SESSION['newPasswordErrMsg'] = "New password must be different from the current password.";
		$isValid = false;
	}

	if (empty($confirm_password)) {
		$_SESSION['confirmPasswordErrMsg'] = "Confirm password is required.";
		$isValid = false;
	}
	elseif ($confirm_password !== $new_password) {
		$_SESSION['confirmPasswordErrMsg'] = "Passwords do not match.";
		$isValid = false;
	}

	if (!$isValid) {
		header("Location: settingsIndexController.php");
	}
	else {
		$isUpdated = updatePassword($_SESSION['username'], $new_password);
		if ($isUpdated) {
			$_SESSION['successMsg'] = "Password updated successfully.";
			header("Location: settingsIndexController.php");
		}
		else {
			$_SESSION['globalErrMsg'] = "Password update failed. Please try again";
			header("Location: settingsIndexController.php");
		}
	}
}
else {
	$_SESSION['globalErrMsg'] = "Something went wrong";
	header("Location: settingsIndexController.php");
}
?>