<?php
    session_start();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../CSS/style_common_dash.css">
    <link rel="stylesheet" href="../CSS/style_categories.css">
    <link rel="icon" type="image/svg+xml" href="../Images/visa_logo.svg">
    <title>Categories &amp; Destinations</title>
</head>

<body>

    <div id="dashboardoption">
        <div id="brand">
            <h1 id="logo">T</h1>
            <h4 id="logo2"><a href="../../Controllers/homeIndexController.php">TravelMate</a></h4>
        </div>

        <ul id="dashboardlist">
            <li><a href="../../Controllers/adminIndexController.php">Dashboard</a></li>
            <li class="active"><a href="../../Controllers/categoriesIndexController.php">Categories</a></li>
            <li><a href="admin_page.php?page=analytics">Analytics</a></li>
            <li><a href="../../Controllers/settingsIndexController.php?role=admin">Profile</a></li>
            <li><a href="../../Controllers/logoutController.php">Logout</a></li>
        </ul>

        <div id="sidebaruser">
            <span class="avatar">A</span>
            <div>
                <p id="sidebarname">Admin</p>
                <p id="sidebarstatus">Online</p>
            </div>
        </div>
    </div>

    <div class="header">
        <div id="headertitle">
            <h4>Overview</h4>
            <h3>Categories &amp; Destinations</h3>
        </div>
        <div id="headeruser">
            <input type="button" id="notifybtn" value="&#9776;" title="Notifications">
            <span class="avatar">A</span>
            <div>
                <p id="welcometext">Welcome back</p>
                <p id="welcomename">Hi, Admin</p>
            </div>
        </div>
    </div>

    <div id="maincontent">
        <table id="layouttable">
            <tr>
                <td>
                    <table class="twocol">
                        <tr>
                        
                            <td>
                                <fieldset id="categoryform">
                                    <legend>Travel Classification</legend>
                                    <p>Add / Edit Category</p>
                                    <!--Form-->
                                    <form action="../../Controllers/categoriesController.php" method="post" onsubmit="return checkCategory(this);" novalidate>
                                        <input type="hidden" name="edit_index" id="categoryIndex" value="-1">
                                        <label for="category_name">Category Name</label>
                                        <span id="error1" class="error"><?php
                                            if (isset($_SESSION["categoryErrMsg"])) {
                                                echo $_SESSION["categoryErrMsg"];
                                                unset($_SESSION["categoryErrMsg"]);
                                            }
                                        ?></span>
                                        <input type="text" id="category_name" name="category_name"
                                            placeholder="Enter category name">

                                        <input type="submit" class="btnfull" value="Save Category">
                                        <p id="categorymessage" class="formmessage"></p>
                                    </form>
                                </fieldset>
                            </td>

                            <td>
                                <fieldset id="destinationform">
                                    <legend>Travel Locations</legend>
                                    <p>Add / Edit Destination</p>
                                    <!--Form-->
                                    <form action="../../Controllers/categoriesController.php" method="post" onsubmit="return checkDestination(this);" novalidate>
                                        <input type="hidden" name="edit_index" id="destinationIndex" value="-1">
                                        <label for="destination_name">Destination Name</label>
                                        <span id="error2" class="error"><?php
                                            if (isset($_SESSION["destinationNameErrMsg"])) {
                                                echo $_SESSION["destinationNameErrMsg"];
                                                unset($_SESSION["destinationNameErrMsg"]);
                                            }
                                        ?></span>
                                        <input type="text" id="destination_name" name="destination_name"
                                            placeholder="Enter destination name">

                                        <label for="country">Country</label>
                                        <span id="error3" class="error"><?php
                                            if (isset($_SESSION["countryErrMsg"])) {
                                                echo $_SESSION["countryErrMsg"];
                                                unset($_SESSION["countryErrMsg"]);
                                            }
                                        ?></span>
                                        <input type="text" id="country" name="country" placeholder="Enter country">

                                        <input type="submit" class="btnfull" value="Save Destination">
                                        <p id="destinationmessage" class="formmessage"></p>
                                    </form>
                                </fieldset>
                            </td>
                        </tr>
                    </table>
                </td>
            </tr>

            <tr>
                <td>
                    <table class="twocol">
                        <tr>

                            <td>
                                <fieldset id="categorylist">
                                    <legend>Existing Categories</legend>
                                    <p>Category List</p>
                                    <table class="datatable">
                                        <thead>
                                            <tr>
                                                <th>Category</th>
                                                <th>Action</th>
                                            </tr>
                                        </thead>
                                        <tbody id="categoryTable"></tbody>
                                    </table>
                                </fieldset>
                            </td>

                            <td>
                                <fieldset id="destinationlist">
                                    <legend>Existing Destinations</legend>
                                    <p>Destination List</p>
                                    <table class="datatable">
                                        <thead>
                                            <tr>
                                                <th>Destination</th>
                                                <th>Country</th>
                                                <th>Action</th>
                                            </tr>
                                        </thead>
                                        <tbody id="destinationTable"></tbody>
                                    </table>
                                </fieldset>
                            </td>
                        </tr>
                    </table>
                </td>
            </tr>
        </table>
    </div>

    <!-- Use the validated values once, after the redirect. -->
    <?php if (isset($_SESSION["savedCategory"])) { ?>
        <input type="hidden" id="savedCategory" value="<?php echo htmlspecialchars($_SESSION["savedCategory"]); ?>">
        <input type="hidden" id="savedIndex" value="<?php echo $_SESSION["savedIndex"]; ?>">
        <?php unset($_SESSION["savedCategory"], $_SESSION["savedIndex"]); ?>
    <?php } elseif (isset($_SESSION["savedDestination"])) { ?>
        <input type="hidden" id="savedDestination" value="<?php echo htmlspecialchars($_SESSION["savedDestination"]); ?>">
        <input type="hidden" id="savedCountry" value="<?php echo htmlspecialchars($_SESSION["savedCountry"]); ?>">
        <input type="hidden" id="savedIndex" value="<?php echo $_SESSION["savedIndex"]; ?>">
        <?php unset($_SESSION["savedDestination"], $_SESSION["savedCountry"], $_SESSION["savedIndex"]); ?>
    <?php } ?>

    <script src="../JS/travel_data.js"></script>
    <script src="../JS/dashboard.js"></script>
    <script src="../JS/validate_categories.js"></script>
</body>

</html>
