<?php
require "../Models/RegisterUser.php";

session_start();
$_SESSION['fnameErrMsg'] = "";
$_SESSION['lnameErrMsg'] = "";
$_SESSION['emailErrMsg'] = "";
$_SESSION['passwordErrMsg'] = "";
$_SESSION['confirmPasswordErrMsg'] = "";
$_SESSION['roleErrMsg'] = "";
$_SESSION['globalErrMsg'] = "";

if ($_SERVER['REQUEST_METHOD'] === "POST") {
	$first_name = trim(htmlspecialchars($_POST['first_name']));
	$last_name = trim(htmlspecialchars($_POST['last_name']));
	$email = strtolower(trim(htmlspecialchars($_POST['user_mail'])));
	$password = htmlspecialchars($_POST['user_password']);
	$confirm_password = htmlspecialchars($_POST['confirm_password']);
	$role = htmlspecialchars($_POST['role']);

	$_SESSION['first_name'] = $first_name;
	$_SESSION['last_name'] = $last_name;
	$_SESSION['email'] = $email;
	$_SESSION['role'] = $role;

	$isValid = true;

	// Check First Name
	if (empty($first_name)) {
		$_SESSION['fnameErrMsg'] = "First name is required.";
		$isValid = false;
	}
	elseif (strlen($first_name) < 3) {
		$_SESSION['fnameErrMsg'] = "First name must be at least 3 characters long.";
		$isValid = false;
	}
	elseif (!preg_match('/^[a-zA-Z]+$/', $first_name)) {
		$_SESSION['fnameErrMsg'] = "First name can only contain letters.";
		$isValid = false;
	}

	// Check Last Name
	if (empty($last_name)) {
		$_SESSION['lnameErrMsg'] = "Last name is required.";
		$isValid = false;
	}
	elseif (strlen($last_name) < 3) {
		$_SESSION['lnameErrMsg'] = "Last name must be at least 3 characters long.";
		$isValid = false;
	}
	elseif (!preg_match('/^[a-zA-Z]+$/', $last_name)) {
		$_SESSION['lnameErrMsg'] = "Last name can only contain letters.";
		$isValid = false;
	}

	// Check Email
	if (empty($email)) {
		$_SESSION['emailErrMsg'] = "Email is required.";
		$isValid = false;
	}
	elseif (!preg_match('/^[^\s@]+@[^\s@]+\.[^\s@]+$/', $email)) {
		$_SESSION['emailErrMsg'] = "Please enter a valid email address.";
		$isValid = false;
	}
	elseif (emailExists($email)) {
		$_SESSION['emailErrMsg'] = "This email is already registered.";
		$isValid = false;
	}

	// Check Password
	if (empty($password)) {
		$_SESSION['passwordErrMsg'] = "Password is required.";
		$isValid = false;
	}
	elseif (strlen($password) < 8) {
		$_SESSION['passwordErrMsg'] = "Password must be at least 8 characters long.";
		$isValid = false;
	}
	elseif (preg_match('/\s/', $password)) {
		$_SESSION['passwordErrMsg'] = "Password cannot have spaces.";
		$isValid = false;
	}
	elseif (!preg_match('/^[\x20-\x7E\x{00A0}-\x{FFFF}]+$/u', $password)) {
		$_SESSION['passwordErrMsg'] = "Password contains invalid characters.";
		$isValid = false;
	}
	elseif (!preg_match('/[A-Z]/', $password)) {
		$_SESSION['passwordErrMsg'] = "Password must contain at least one uppercase letter.";
		$isValid = false;
	}
	elseif (!preg_match('/[a-z]/', $password)) {
		$_SESSION['passwordErrMsg'] = "Password must contain at least one lowercase letter.";
		$isValid = false;
	}
	elseif (!preg_match('/\d/', $password)) {
		$_SESSION['passwordErrMsg'] = "Password must contain at least one digit.";
		$isValid = false;
	}
	elseif (!preg_match('/[!@#$%^&*(),.?":{}|<>]/', $password)) {
		$_SESSION['passwordErrMsg'] = "Password must contain at least one special character.";
		$isValid = false;
	}

	// Check Confirm Password
	if (empty($confirm_password)) {
		$_SESSION['confirmPasswordErrMsg'] = "Confirm password is required.";
		$isValid = false;
	}
	elseif ($confirm_password !== $password) {
		$_SESSION['confirmPasswordErrMsg'] = "Passwords do not match.";
		$isValid = false;
	}

	// Check Role
	if (empty($role)) {
		$_SESSION['roleErrMsg'] = "Role is required.";
		$isValid = false;
	}
	elseif (!in_array($role, ["Admin", "Manager", "Guide", "Tourist"])) {
		$_SESSION['roleErrMsg'] = "Please select a valid role.";
		$isValid = false;
	}

	if (!$isValid) {
		header("Location: registrationIndexController.php");
	}
	else {
		$isRegistered = registerUser($first_name, $last_name, $email, $password, $role);
		if ($isRegistered) {
			$_SESSION['registeredEmail'] = $email;
			header("Location: loginIndexController.php");
		}
		else {
			$_SESSION['globalErrMsg'] = "Registration failed. Please try again";
			header("Location: registrationIndexController.php");
		}
	}
}
else {
	$_SESSION['globalErrMsg'] = "Something went wrong";
	header("Location: registrationIndexController.php");
}
?>