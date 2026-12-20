<?php 

require "../Models/Tour.php";

session_start();
$_SESSION['destinationErrMsg'] = "";
$_SESSION['budgetErrMsg'] = "";
$_SESSION['globalErrMsg'] = "";
$_SESSION['searchResults'] = [];

if (!isset($_SESSION['username']) || $_SESSION['role'] !== "tourist") {
	header("Location: loginIndexController.php");
	exit;
}

if ($_SERVER['REQUEST_METHOD'] === "GET") {
	$destination = trim(htmlspecialchars($_GET['destination']));
	$max_budget = trim(htmlspecialchars($_GET['max_budget']));

	$_SESSION['destination'] = $destination;
	$_SESSION['max_budget'] = $max_budget;

	$isValid = true;

	// Check that at least one filter is selected
	if (empty($destination) && empty($max_budget)) {
		$_SESSION['globalErrMsg'] = "Please select a destination or a budget to search.";
		$isValid = false;
	}

	// Check Destination
	if (!empty($destination)) {
		if (strlen($destination) > 100) {
			$_SESSION['destinationErrMsg'] = "Please select a valid destination.";
			$isValid = false;
		}
		elseif (!preg_match('/^[a-zA-Z ,.\'-]+$/', $destination)) {
			$_SESSION['destinationErrMsg'] = "Destination contains invalid characters.";
			$isValid = false;
		}
		elseif (!destinationExists($destination)) {
			$_SESSION['destinationErrMsg'] = "Please select a valid destination.";
			$isValid = false;
		}
	}

	// Check Max Budget
	if (!empty($max_budget)) {
		if (!ctype_digit($max_budget)) {
			$_SESSION['budgetErrMsg'] = "Budget must be a number.";
			$isValid = false;
		}
		elseif (!in_array($max_budget, ["500", "800", "1000"])) {
			$_SESSION['budgetErrMsg'] = "Please select a valid budget.";
			$isValid = false;
		}
	}

	if (!$isValid) {
		header("Location: touristIndexController.php");
	}
	else {
		$results = searchTours($destination, (int)$max_budget);
		if ($results !== false) {
			$_SESSION['searchResults'] = $results;
			header("Location: touristIndexController.php#populartours");
		}
		else {
			$_SESSION['globalErrMsg'] = "Search failed. Please try again";
			header("Location: touristIndexController.php");
		}
	}
}
else {
	$_SESSION['globalErrMsg'] = "Something went wrong";
	header("Location: touristIndexController.php");
}
?>