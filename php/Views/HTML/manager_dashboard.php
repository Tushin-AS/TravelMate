<?php
    session_start();
?>

<!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="stylesheet" href="../CSS/style_common_dash.css">
        <link rel="stylesheet" href="../CSS/style_manager_dash.css">
        <link rel="icon" type="image/svg+xml" href="../Images/visa_logo.svg">
        <title>Agency Manager Dashboard</title>
    </head>
    <body>

        <div id="dashboardoption">
            <div id="brand">
                <h1 id="logo">T</h1>
                <h4 id="logo2"><a href="../../Controllers/homeIndexController.php">TravelMate</a></h4>
            </div>

            <ul id="dashboardlist">
                <li id="dashboardItem" class="active"><a href="../../Controllers/managerDashIndexController.php">Dashboard</a></li>
                <li><a href="../../Controllers/manage_packageIndexController.php">Manage Packages</a></li>
                <li id="recentbookingsMenu"><a href="#recentbookings">Bookings</a></li>
                <li><a href="../../Controllers/tourguideIndexController.php?from=manager#assignedschedule">Guide Schedule</a></li>
                <li id="statstableMenu"><a href="#statstable">Reports</a></li>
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
                <h3 id="pageTitle">Agency Manager Dashboard</h3>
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
                <tr id="statsRow">
                    <td>
                        <table id="statstable">
                            <tr>
                                <td class="statcard blue">
                                    <span class="statarrow">&#8599;</span>
                                    <span class="staticon">&#9636;</span>
                                    <div>
                                        <p class="statlabel"><a href="../../Controllers/manage_packageIndexController.php">Packages</a></p>
                                        <p class="statnumber">34</p>
                                    </div>
                                </td>
                                <td class="statcard green">
                                    <span class="statarrow">&#8599;</span>
                                    <span class="staticon">&#9638;</span>
                                    <div>
                                        <p class="statlabel"><a href="#recentbookings">Bookings</a></p>
                                        <p class="statnumber">56</p>
                                    </div>
                                </td>
                                <td class="statcard red">
                                    <span class="statarrow">&#8599;</span>
                                    <span class="staticon">&#9639;</span>
                                    <div>
                                        <p class="statlabel"><a href="#recentbookings">Pending</a></p>
                                        <p class="statnumber">12</p>
                                    </div>
                                </td>
                                <td class="statcard orange">
                                    <span class="statarrow">&#8599;</span>
                                    <span class="staticon">&#9786;</span>
                                    <div>
                                        <p class="statlabel"><a href="../../Controllers/tourguideIndexController.php?from=manager#assignedschedule">Guides</a></p>
                                        <p class="statnumber">18</p>
                                    </div>
                                </td>
                            </tr>
                        </table>
                    </td>
                </tr>

                <tr id="bookingsRow">
                    <td>
                        <fieldset id="recentbookings">
                            <legend>Latest Activity</legend>
                            <p>Recent Bookings</p>
                            <a href="#recentbookings" id="viewAllBookings" class="viewall">View All &rarr;</a>
                            <table class="datatable">
                                <thead>
                                    <tr>
                                        <th>Customer</th>
                                        <th>Package</th>
                                        <th>Date</th>
                                        <th>Amount</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>Noman</td>
                                        <td>Bali Adventure</td>
                                        <td>12 May 2024</td>
                                        <td>$499</td>
                                        <td><span class="status approved">Approved</span></td>
                                    </tr>
                                    <tr>
                                        <td>Labib</td>
                                        <td>Swiss Alps Escape</td>
                                        <td>10 Jun 2024</td>
                                        <td>$899</td>
                                        <td><span class="status pending">Pending</span></td>
                                    </tr>
                                    <tr>
                                        <td>Tushin</td>
                                        <td>Thailand Explorer</td>
                                        <td>22 Jun 2024</td>
                                        <td>$699</td>
                                        <td><span class="status pending">Pending</span></td>
                                    </tr>
                                </tbody>
                            </table>
                        </fieldset>
                    </td>
                </tr>

                <tr id="actionsRow">
                    <td>
                        <div id="actionbuttons">
                            <input type="button" id="addpackagebtn" value="Add New Package" onclick="location.href='../../Controllers/manage_packageIndexController.php#packageform'">
                            <input type="button" id="assignguidebtn" class="btnteal" value="View Guide Schedule" onclick="location.href='../../Controllers/tourguideIndexController.php?from=manager#assignedschedule'">
                            <input type="button" id="viewreportsbtn" class="btnlight" value="View Reports" onclick="location.href='#statstable'">
                        </div>
                    </td>
                </tr>
            </table>
        </div>

        <script src="../JS/travel_data.js"></script>
        <script src="../JS/dashboard.js"></script>
    </body>
</html>
