<?php 

require "../Models/User.php";

session_start();
$_SESSION['fullNameErrMsg'] = "";
$_SESSION['emailErrMsg'] = "";
$_SESSION['phoneErrMsg'] = "";
$_SESSION['globalErrMsg'] = "";
$_SESSION['successMsg'] = "";

if (!isset($_SESSION['username'])) {
	header("Location: LoginIndexController.php");
	exit;
}

if ($_SERVER['REQUEST_METHOD'] === "POST") {
	$full_name = trim(htmlspecialchars($_POST['full_name']));
	$email = strtolower(trim(htmlspecialchars($_POST['user_mail'])));
	$phone = trim(htmlspecialchars($_POST['phone']));

	$_SESSION['full_name'] = $full_name;
	$_SESSION['email'] = $email;
	$_SESSION['phone'] = $phone;

	$isValid = true;

	if (empty($full_name)) {
		$_SESSION['fullNameErrMsg'] = "Full name is required.";
		$isValid = false;
	}
	elseif (strlen($full_name) < 3) {
		$_SESSION['fullNameErrMsg'] = "Full name must be at least 3 characters long.";
		$isValid = false;
	}
	elseif (!preg_match('/^[a-zA-Z]+( [a-zA-Z]+)*$/', $full_name)) {
		$_SESSION['fullNameErrMsg'] = "Full name can only contain letters and single spaces.";
		$isValid = false;
	}

	if (empty($email)) {
		$_SESSION['emailErrMsg'] = "Email is required.";
		$isValid = false;
	}
	elseif (!preg_match('/^[^\s@]+@[^\s@]+\.[^\s@]+$/', $email)) {
		$_SESSION['emailErrMsg'] = "Please enter a valid email address.";
		$isValid = false;
	}
	elseif ($email !== $_SESSION['username'] && emailExists($email)) {
		$_SESSION['emailErrMsg'] = "This email is already used by another account.";
		$isValid = false;
	}

	if (!empty($phone)) {
		if (!preg_match('/^\+?[0-9]{10,15}$/', $phone)) {
			$_SESSION['phoneErrMsg'] = "Phone must be 10 to 15 digits, with an optional + at the start.";
			$isValid = false;
		}
	}

	if (!$isValid) {
		header("Location: settingsIndexController.php");
	}
	else {
		$isUpdated = updateProfile($_SESSION['username'], $full_name, $email, $phone);
		if ($isUpdated) {
			$_SESSION['username'] = $email;
			$_SESSION['successMsg'] = "Profile updated successfully.";
			header("Location: settingsIndexController.php");
		}
		else {
			$_SESSION['globalErrMsg'] = "Profile update failed. Please try again";
			header("Location: settingsIndexController.php");
		}
	}
}
else {
	$_SESSION['globalErrMsg'] = "Something went wrong";
	header("Location: settingsIndexController.php");
}
?>