<?php 

require "../Models/Tour.php";

session_start();
$_SESSION['packageErrMsg'] = "";
$_SESSION['statusErrMsg'] = "";
$_SESSION['globalErrMsg'] = "";
$_SESSION['successMsg'] = "";

if (!isset($_SESSION['username']) || $_SESSION['role'] !== "guide") {
	header("Location: LoginIndexController.php");
	exit;
}

if ($_SERVER['REQUEST_METHOD'] === "POST") {
	$package = trim(htmlspecialchars($_POST['sel_p']));
	$status = trim(htmlspecialchars($_POST['status']));

	$_SESSION['package'] = $package;
	$_SESSION['status'] = $status;

	$isValid = true;

	// Check Package
	if (empty($package)) {
		$_SESSION['packageErrMsg'] = "Package is required.";
		$isValid = false;
	}
	elseif (!in_array($package, ["bali", "switzerland", "thailand"])) {
		$_SESSION['packageErrMsg'] = "Please select a valid package.";
		$isValid = false;
	}
	elseif (!isGuideAssigned($_SESSION['username'], $package)) {
		$_SESSION['packageErrMsg'] = "You are not assigned to this package.";
		$isValid = false;
	}

	// Check Status
	if (empty($status)) {
		$_SESSION['statusErrMsg'] = "Status is required.";
		$isValid = false;
	}
	elseif (!in_array($status, ["scheduled", "inprogress", "completed", "delayed"])) {
		$_SESSION['statusErrMsg'] = "Please select a valid status.";
		$isValid = false;
	}

	if (!$isValid) {
		header("Location: tourguideIndexController.php#managetrip");
	}
	else {
		$isUpdated = updateTourStatus($_SESSION['username'], $package, $status);
		if ($isUpdated) {
			$_SESSION['successMsg'] = "Tour status updated successfully.";
			header("Location: tourguideIndexController.php#managetrip");
		}
		else {
			$_SESSION['globalErrMsg'] = "Status update failed. Please try again";
			header("Location: tourguideIndexController.php#managetrip");
		}
	}
}
else {
	$_SESSION['globalErrMsg'] = "Something went wrong";
	header("Location: tourguideIndexController.php");
}
?>