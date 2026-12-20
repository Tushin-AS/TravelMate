<?php
session_start();

if ($_SERVER["REQUEST_METHOD"] != "POST") {
    header("Location: categoriesIndexController.php");
    exit;
}

// The current demo login uses JavaScript.
if (isset($_SESSION["role"]) && $_SESSION["role"] != "admin") {
    header("Location: loginIndexController.php");
    exit;
}

$_SESSION["categoryErrMsg"] = "";
$_SESSION["destinationNameErrMsg"] = "";
$_SESSION["countryErrMsg"] = "";
unset($_SESSION["savedCategory"], $_SESSION["savedDestination"], $_SESSION["savedCountry"]);

$index = "-1";
if (isset($_POST["edit_index"])) {
    $index = $_POST["edit_index"];
}

if (!is_string($index) || !preg_match('/^(-1|[0-9]+)$/D', $index)) {
    header("Location: categoriesIndexController.php");
    exit;
}

// Save Category
if (isset($_POST["category_name"])) {
    $category = "";
    if (is_string($_POST["category_name"])) {
        $category = trim($_POST["category_name"]);
    }

    if ($category == "") {
        $_SESSION["categoryErrMsg"] = "Category name is required.";
    }
    elseif (strlen($category) < 3) {
        $_SESSION["categoryErrMsg"] = "Category name must be at least 3 characters long.";
    }
    elseif (!preg_match('/^[a-zA-Z][a-zA-Z -]*$/', $category)) {
        $_SESSION["categoryErrMsg"] = "Use letters, spaces and hyphens only.";
    }
    else {
        $_SESSION["savedCategory"] = $category;
        $_SESSION["savedIndex"] = $index;
    }
}

// Save Destination
elseif (isset($_POST["destination_name"]) || isset($_POST["country"])) {
    $destination = "";
    $country = "";

    if (isset($_POST["destination_name"]) && is_string($_POST["destination_name"])) {
        $destination = trim($_POST["destination_name"]);
    }
    if (isset($_POST["country"]) && is_string($_POST["country"])) {
        $country = trim($_POST["country"]);
    }

    $isValid = true;

    if ($destination == "") {
        $_SESSION["destinationNameErrMsg"] = "Destination name is required.";
        $isValid = false;
    }
    elseif (strlen($destination) < 3) {
        $_SESSION["destinationNameErrMsg"] = "Destination name must be at least 3 characters long.";
        $isValid = false;
    }
    elseif (!preg_match("/^[a-zA-Z][a-zA-Z .'-]*$/", $destination)) {
        $_SESSION["destinationNameErrMsg"] = "Please enter a valid destination name.";
        $isValid = false;
    }

    if ($country == "") {
        $_SESSION["countryErrMsg"] = "Country is required.";
        $isValid = false;
    }
    elseif (strlen($country) < 3) {
        $_SESSION["countryErrMsg"] = "Country must be at least 3 characters long.";
        $isValid = false;
    }
    elseif (!preg_match("/^[a-zA-Z][a-zA-Z .'-]*$/", $country)) {
        $_SESSION["countryErrMsg"] = "Please enter a valid country name.";
        $isValid = false;
    }

    if ($isValid) {
        $_SESSION["savedDestination"] = $destination;
        $_SESSION["savedCountry"] = $country;
        $_SESSION["savedIndex"] = $index;
    }
}

header("Location: categoriesIndexController.php");
exit;
?>
