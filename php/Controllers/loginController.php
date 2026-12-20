<?php 

require_once "../php/Models/User.php";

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
		$_SESSION['usernameErrMsg'] = "Email is required.";
		header("Location: LoginIndexController.php");
	}
	elseif (!preg_match('/^[^\s@]+@[^\s@]+\.[^\s@]+$/', $username)) {
		$_SESSION['usernameErrMsg'] = "Please enter a valid email address.";
		header("Location: LoginIndexController.php");
	}
	elseif (empty($password)) {
		$_SESSION['passwordErrMsg'] = "Password is required.";
		header("Location: LoginIndexController.php");
	}
	elseif (strlen($password) < 8) {
		$_SESSION['passwordErrMsg'] = "Password must be at least 8 characters long.";
		header("Location: LoginIndexController.php");
	}
	elseif (preg_match('/\s/', $password)) {
		$_SESSION['passwordErrMsg'] = "Password cannot have spaces.";
		header("Location: LoginIndexController.php");
	}
	elseif (!preg_match('/^[\x20-\x7E\x{00A0}-\x{FFFF}]+$/u', $password)) {
		$_SESSION['passwordErrMsg'] = "Password contains invalid characters.";
		header("Location: LoginIndexController.php");
	}
	else {
		$isValidUser = creadentialsMatch($username, $password);
		if ($isValidUser) {
			$role = getUserRole($username);
			$_SESSION['username'] = $username;
			$_SESSION['role'] = $role;

			if ($role === "admin") {
				header("Location: ../php/Controllers/adminIndexController.php");
			}
			elseif ($role === "manager") {
				header("Location: ../php/Controllers/managerDashIndexController.php");
			}
			elseif ($role === "guide") {
				header("Location: ../php/Controllers/tourguideIndexController.php");
			}
			elseif ($role === "tourist") {
				header("Location: ../php/Controllers/touristIndexController.php");
			}
			else {
				$_SESSION['globalErrMsg'] = "User role is not valid";
				header("Location: LoginIndexController.php");
			}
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