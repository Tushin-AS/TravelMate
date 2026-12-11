<?php 

require __DIR__ . "/../Models/CreateUser.php";

session_start();
$_SESSION['globalErrMsg'] = "";

if ($_SERVER['REQUEST_METHOD'] === "POST") {
	$first_name = $_POST['first_name'] ?? "";
	$last_name = $_POST['last_name'] ?? "";
	$user_mail = $_POST['user_mail'] ?? "";
	$user_password = $_POST['user_password'] ?? "";
	$role = $_POST['role'] ?? "";

	// keep the entered values so the form can be refilled (never the password)
	$_SESSION['first_name'] = $first_name;
	$_SESSION['last_name'] = $last_name;
	$_SESSION['user_mail'] = $user_mail;
	$_SESSION['role'] = $role;

	if (!in_array($role, ["Staff", "Traveler"], true)) {
		$_SESSION['globalErrMsg'] = "Invalid role selected";
		header("Location: ../Views/HTML/registration.php");
	}
	elseif (emailExists($user_mail)) {
		$_SESSION['globalErrMsg'] = "This email is already registered";
		header("Location: ../Views/HTML/registration.php");
	}
	else {
		$isRegistered = registerUser($first_name, $last_name, $user_mail, $user_password, $role);

		if ($isRegistered) {
			unset($_SESSION['first_name'], $_SESSION['last_name'], $_SESSION['role']);
			$_SESSION['successMsg'] = "Registration successful. Please log in.";
			header("Location: IndexController.php");
		}
		else {
			$_SESSION['globalErrMsg'] = "Registration failed. Please try again";
			header("Location: ../Views/HTML/registration.php");
		}
	}
}
else {
	$_SESSION['globalErrMsg'] = "Something went wrong";
	header("Location: ../Views/HTML/registration.php");
}
exit;
?>