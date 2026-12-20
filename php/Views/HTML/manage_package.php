<?php
    session_start();
?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="stylesheet" href="../CSS/style_common_dash.css">
        <link rel="stylesheet" href="../CSS/style_manage_package.css">
        <link rel="icon" type="image/svg+xml" href="../Images/visa_logo.svg">
        <title>Manage Packages</title>
    </head>

    <body>

        <div id="dashboardoption">
            <div id="brand">
                <h1 id="logo">T</h1>
                <h4 id="logo2"><a href="../../Controllers/homeIndexController.php">TravelMate</a></h4>
            </div>

            <ul id="dashboardlist">
                <li><a href="../../Controllers/managerDashIndexController.php">Dashboard</a></li>
                <li class="active"><a href="../../Controllers/manage_packageIndexController.php">Manage Packages</a></li>
                <li><a href="../../Controllers/managerDashIndexController.php#recentbookings">Bookings</a></li>
                <li><a href="../../Controllers/tourguideIndexController.php?from=manager#assignedschedule">Guide Schedule</a></li>
                <li><a href="../../Controllers/managerDashIndexController.php#statstable">Reports</a></li>
                <li><a href="../../Controllers/settingsIndexController.php?role=manager">Profile</a></li>
                <li><a href="../../Controllers/logoutController.php">Logout</a></li>
            </ul>

            <div id="sidebaruser">
                <span class="avatar">M</span>
                <div>
                    <p id="sidebarname">Agency Manager</p>
                    <p id="sidebarstatus">Online</p>
                </div>
            </div>
        </div>

        <div class="header">
            <div id="headertitle">
                <h4>Overview</h4>
                <h3>Manage Packages</h3>
            </div>
            <div id="headeruser">
                <input type="button" id="notifybtn" value="&#9776;" title="Notifications">
                <span class="avatar">M</span>
                <div>
                    <p id="welcometext">Welcome back</p>
                    <p id="welcomename">Hi, Manager</p>
                </div>
            </div>
        </div>

        <div id="maincontent">
            <table id="layouttable">
            
                <tr>
                    <td>
                        <fieldset id="packageform">
                            <legend>Package Management</legend>
                            <p>Add / Edit Package</p>
                            <!--Form-->
                            <form action="../../Controllers/manage_packageController.php" id="packageEntryForm" onsubmit="return checkPackage(this);" novalidate>
                                <table id="formtable">
                                    <tr>
                                        <td>
                                            <label for="package">Package Name</label>
                                            <span id="error1" class="error"></span>
                                            <input type="text" id="package" name="package" placeholder="Enter package name">
                                        </td>
                                        <td>
                                            <label for="destination">Destination</label>
                                            <span id="error2" class="error"></span>
                                            <select id="destination" name="destination">
                                                <option value="">Select destination</option>
                                            </select>
                                        </td>
                                        <td>
                                            <label for="category">Category</label>
                                            <span id="error3" class="error"></span>
                                            <select id="category" name="category">
                                                <option value="">Select category</option>
                                            </select>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>
                                            <label for="package_price">Price ($)</label>
                                            <span id="error4" class="error"></span>
                                            <input type="number" id="package_price" name="package_price" min="0.01" step="0.01" placeholder="Enter price">
                                        </td>
                                        <td>
                                            <label for="package_days">Duration (Days)</label>
                                            <span id="error5" class="error"></span>
                                            <input type="number" id="package_days" name="package_days" min="1" placeholder="Enter number of days">
                                        </td>
                                        <td>
                                            <label for="seats">Available Seats</label>
                                            <span id="error6" class="error"></span>
                                            <input type="number" id="seats" name="seats" min="1" placeholder="Enter seats">
                                        </td>
                                    </tr>
                                    <tr>
                                        <td colspan="3">
                                            <label for="itinerary">Itinerary</label>
                                            <span id="error7" class="error"></span>
                                            <input type="text" id="itinerary" name="itinerary" placeholder="Enter a short tour itinerary...">
                                        </td>
                                    </tr>
                                </table>

                                <input type="submit" class="btnteal" value="Save Package">
                                <p class="formmessage" id="packagemessage"></p>
                            </form>
                        </fieldset>
                    </td>
                </tr>

                <tr>
                    <td>
                        <fieldset id="packagelist">
                            <legend>Existing Packages</legend>
                            <p>Package List</p>
                            <table class="datatable">
                                <thead>
                                    <tr>
                                        <th>Package</th>
                                        <th>Destination</th>
                                        <th>Price</th>
                                        <th>Duration</th>
                                        <th>Seats</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody id="packageTable"></tbody>
                            </table>
                        </fieldset>
                    </td>
                </tr>
            </table>
        </div>

        <script src="../JS/travel_data.js"></script>
        <script src="../JS/dashboard.js"></script>
        <script src="../JS/validate_package.js"></script>
    </body>
</html>
