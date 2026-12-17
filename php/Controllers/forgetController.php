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
		header("Location: ForgetIndexController.php");
	}
	elseif (!preg_match('/^[^\s@]+@[^\s@]+\.[^\s@]+$/', $username)) {
		$_SESSION['usernameErrMsg'] = "Please enter a valid email address.";
		header("Location: ForgetIndexController.php");
	}
	else {
		$isValidUser = emailExists($username);
		if ($isValidUser) {
			$token = bin2hex(random_bytes(32));
			$tokenHash = hash('sha256', $token);
			$expiry = date("Y-m-d H:i:s", time() + 3600);

			$isSaved = saveResetToken($username, $tokenHash, $expiry);
			if ($isSaved) {
				$resetLink = "http://localhost/TravelMate/Views/resetPassword.php?token=" . $token;
				$subject = "TravelMate Password Reset";
				$message = "Click the link below to reset your password. It expires in 1 hour.\n\n" . $resetLink;
				mail($username, $subject, $message);
			}
			else {
				$_SESSION['globalErrMsg'] = "Something went wrong. Please try again";
				header("Location: ForgetIndexController.php");
				exit;
			}
		}

		// Same message whether the email exists or not
		$_SESSION['successMsg'] = "If this email is registered, a password reset link has been sent.";
		header("Location: ForgetIndexController.php");
	}
}
else {
	$_SESSION['globalErrMsg'] = "Something went wrong";
	header("Location: ForgetIndexController.php");
}
?>

function saveResetToken($email, $tokenHash, $expiry) {
	$conn = getConnection();

	$stmt = $conn->prepare("UPDATE users SET reset_token = ?, reset_expiry = ? WHERE email = ?");
	$stmt->bind_param("sss", $tokenHash, $expiry, $email);
	$result = $stmt->execute();

	$stmt->close();
	$conn->close();

	return $result;
}