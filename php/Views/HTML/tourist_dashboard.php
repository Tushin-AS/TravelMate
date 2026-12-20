<?php
    session_start();
?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="stylesheet" href="../CSS/style_common_dash.css">
        <link rel="stylesheet" href="../CSS/style_tourist_dash.css">
        <link rel="icon" type="image/svg+xml" href="../Images/visa_logo.svg">
        <title>Tourist Dashboard</title>
    </head>
    <body>

        <div id="dashboardoption">
            <div id="brand">
                <h1 id="logo">T</h1>
                <h4 id="logo2"><a href="../../Controllers/homeIndexController.php">TravelMate</a></h4>
            </div>

            <ul id="dashboardlist">
                <li id="dashboardItem" class="active"><a href="../../Controllers/touristIndexController.php">Dashboard</a></li>
                <li id="searchcardMenu"><a href="?page=search">Search Tours</a></li>
                <li><a href="../../Controllers/tour_bookingIndexController.php">My Bookings</a></li>
                <li><a href="../../Controllers/reviewIndexController.php">Reviews</a></li>
                <li><a href="../../Controllers/settingsIndexController.php">Profile</a></li>
                <li><a href="../../Controllers/logoutController.php">Logout</a></li>
            </ul>

            <div id="sidebaruser">
                <span class="avatar">T</span>
                <div>
                    <p id="sidebarname">Tourist</p>
                    <p id="sidebarstatus">Online</p>
                </div>
            </div>
        </div>

        <div class="header">
            <div id="headertitle">
                <h4>Overview</h4>
                <h3 id="pageTitle">Tourist Dashboard</h3>
            </div>

            <div id="headeruser">
                <input type="button" id="notifybtn" value="&#9776;" title="Notifications">
                <span class="avatar">T</span>
                <div>
                    <p id="welcometext">Welcome back</p>
                    <p id="welcomename">Hi, Tourist</p>
                </div>
            </div>
        </div>

        <div id="maincontent">
            <table id="layouttable">
                <tr>
                    <td>
                        <fieldset id="searchcard">
                            <legend>Find Your Next Journey</legend>
                            <p>Search Tours</p>

                            <!--Form-->
                            <form action="../../Controllers/searchToursController.php" method="get" onsubmit="return searchTours(this);" novalidate>

                                <table id="searchtable">
                                    <tr>
                                        <td><label for="destination">Destination</label></td>
                                        <td><label for="max_budget">Max Budget</label></td>
                                        <td></td>
                                    </tr>

                                    <tr>
                                        <td>
                                            <span id="error1" class="error"></span>
                                            <select name="destination" id="destination" onchange="filterTours()">
                                                <option value="">Select Destination</option>
                                            </select>
                                        </td>

                                        <td>
                                            <span id="error2" class="error"></span>
                                            <select name="max_budget" id="max_budget" onchange="filterTours()">
                                                <option value="">Select Budget</option>
                                                <option value="500">Under $500</option>
                                                <option value="800">Under $800</option>
                                                <option value="1000">Under $1000</option>
                                            </select>
                                        </td>

                                        <td>
                                            <input type="submit" id="searchbtn" value="Search">
                                        </td>
                                    </tr>
                                </table>

                            </form>
                        </fieldset>
                    </td>
                </tr>

                <tr>
                    <td>
                        <fieldset id="populartours">
                            <legend>Discover</legend>
                            <p>Popular Tours</p>

                            <table class="datatable">
                                <thead>
                                    <tr>
                                        <th>Package</th>
                                        <th>Destination</th>
                                        <th>Price</th>
                                        <th>Duration</th>
                                    </tr>
                                </thead>

                               <tbody id="popularToursTable"></tbody>
                            </table>
                        </fieldset>
                    </td>
                </tr>

                <tr id="bookingsRow">
                    <td>
                        <fieldset id="recentbookings">
                            <legend>Your Activity</legend>
                            <p>My Recent Bookings</p>

                            <table class="datatable">
                                <thead>
                                    <tr>
                                        <th>Package</th>
                                        <th>Date</th>
                                        <th>Status</th>
                                        <th>Amount</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>Bali Adventure</td>
                                        <td>2024-05-10</td>
                                        <td>Confirmed</td>
                                        <td>$499</td>
                                    </tr>

                                    <tr>
                                        <td>Swiss Alps Escape</td>
                                        <td>2024-06-15</td>
                                        <td>Pending</td>
                                        <td>$899</td>
                                    </tr>

                                    <tr>
                                        <td>Thailand Explorer</td>
                                        <td>2024-07-20</td>
                                        <td>Cancelled</td>
                                        <td>$699</td>
                                    </tr>
                                </tbody>
                            </table>
                        </fieldset>
                    </td>
                </tr>
            </table>
        </div>

        <script src="../JS/travel_data.js"></script>
        <script src="../JS/dashboard.js"></script>
        <script src="../JS/validate_tourist_dash.js"></script>

    </body>
</html>
