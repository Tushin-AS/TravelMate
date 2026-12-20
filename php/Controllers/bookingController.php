<?php 

require "/php/Models/Tour.php";

session_start();
$_SESSION['packageErrMsg'] = "";
$_SESSION['dateErrMsg'] = "";
$_SESSION['touristCountErrMsg'] = "";
$_SESSION['globalErrMsg'] = "";
$_SESSION['successMsg'] = "";

if (!isset($_SESSION['username']) || $_SESSION['role'] !== "tourist") {
	header("Location: /php/Controllers/LoginIndexController.php");
	exit;
}

if ($_SERVER['REQUEST_METHOD'] === "POST") {
	$package = trim(htmlspecialchars($_POST['package']));
	$travel_date = trim(htmlspecialchars($_POST['travel_date']));
	$tourist_count = trim(htmlspecialchars($_POST['tourist_count']));

	$_SESSION['package'] = $package;
	$_SESSION['travel_date'] = $travel_date;
	$_SESSION['tourist_count'] = $tourist_count;

	$isValid = true;

	// Check Package
	if (empty($package)) {
		$_SESSION['packageErrMsg'] = "Please choose a tour package.";
		$isValid = false;
	}
	elseif (!ctype_digit($package)) {
		$_SESSION['packageErrMsg'] = "Please select a valid package.";
		$isValid = false;
	}
	elseif (!tourExists((int)$package)) {
		$_SESSION['packageErrMsg'] = "Please select a valid package.";
		$isValid = false;
	}

	// Check Travel Date
	if (empty($travel_date)) {
		$_SESSION['dateErrMsg'] = "Travel date is required.";
		$isValid = false;
	}
	else {
		$dateObj = DateTime::createFromFormat('Y-m-d', $travel_date);
		if (!$dateObj || $dateObj->format('Y-m-d') !== $travel_date) {
			$_SESSION['dateErrMsg'] = "Please enter a valid date.";
			$isValid = false;
		}
		elseif ($travel_date <= date("Y-m-d")) {
			$_SESSION['dateErrMsg'] = "Travel date must be a future date.";
			$isValid = false;
		}
		elseif ($travel_date > date("Y-m-d", strtotime("+2 years"))) {
			$_SESSION['dateErrMsg'] = "Travel date cannot be more than 2 years ahead.";
			$isValid = false;
		}
	}

	// Check Number of Tourists
	if ($tourist_count === "") {
		$_SESSION['touristCountErrMsg'] = "Number of tourists is required.";
		$isValid = false;
	}
	elseif (!ctype_digit($tourist_count)) {
		$_SESSION['touristCountErrMsg'] = "Number of tourists must be a whole number.";
		$isValid = false;
	}
	elseif ((int)$tourist_count < 1) {
		$_SESSION['touristCountErrMsg'] = "At least 1 tourist is required.";
		$isValid = false;
	}
	elseif ((int)$tourist_count > 20) {
		$_SESSION['touristCountErrMsg'] = "A booking can have at most 20 tourists.";
		$isValid = false;
	}

	// Check duplicate booking for the same package and date
	if ($isValid && bookingExists($_SESSION['username'], (int)$package, $travel_date)) {
		$_SESSION['globalErrMsg'] = "You already have a booking for this package on this date.";
		$isValid = false;
	}

	if (!$isValid) {
		header("Location: tour_bookingIndexController.php#bookcard");
	}
	else {
		$isBooked = createBooking($_SESSION['username'], (int)$package, $travel_date, (int)$tourist_count);
		if ($isBooked) {
			$_SESSION['successMsg'] = "Booking request sent. Status: Pending.";
			header("Location: tour_bookingIndexController.php");
		}
		else {
			$_SESSION['globalErrMsg'] = "Booking failed. Please try again";
			header("Location: tour_bookingIndexController.php#bookcard");
		}
	}
}
else {
	$_SESSION['globalErrMsg'] = "Something went wrong";
	header("Location: tour_bookingIndexController.php");
}
?>