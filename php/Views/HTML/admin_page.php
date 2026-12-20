<?php
    session_start();
?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="stylesheet" href="../CSS/style_common_dash.css">
        <link rel="stylesheet" href="../CSS/style_admin_dash.css">
        <link rel="icon" type="image/svg+xml" href="../Images/visa_logo.svg">
        <title>Admin Dashboard</title>
    </head>

    <body>

        <div id="dashboardoption">
            <div id="brand">
                <h1 id="logo">T</h1>
                <h4 id="logo2"><a href="../../Controllers/homeIndexController.php">TravelMate</a></h4>
            </div>

            <ul id="dashboardlist">
                <li id="dashboardItem" class="active"><a href="../../Controllers/adminIndexController.php">Dashboard</a></li>
                <li><a href="../../Controllers/categoriesIndexController.php">Categories</a></li>
                <li id="performanceMenu"><a href="?page=analytics">Analytics</a></li>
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
                <h3 id="pageTitle">Admin Dashboard</h3>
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
                <tr id="statsRow">
                    <td>
                        <table id="statstable">
                            <tr>
                                <td class="statcard blue">
                                    <span class="statarrow">&#8599;</span>
                                    <span class="staticon">&#9786;</span>
                                    <div>
                                        <p class="statlabel">Users</p>
                                        <p class="statnumber">342</p>
                                    </div>
                                </td>
                                <td class="statcard green">
                                    <span class="statarrow">&#8599;</span>
                                    <span class="staticon">&#9638;</span>
                                    <div>
                                        <p class="statlabel">Bookings</p>
                                        <p class="statnumber">589</p>
                                    </div>
                                </td>
                                <td class="statcard orange">
                                    <span class="statarrow">&#8599;</span>
                                    <span class="staticon">&#9636;</span>
                                    <div>
                                        <p class="statlabel">Packages</p>
                                        <p class="statnumber">24</p>
                                    </div>
                                </td>
                                <td class="statcard teal">
                                    <span class="statarrow">&#8599;</span>
                                    <span class="staticon">&#9639;</span>
                                    <div>
                                        <p class="statlabel"><a href="../../Controllers/categoriesIndexController.php">Categories</a></p>
                                        <p class="statnumber">12</p>
                                    </div>
                                </td>
                                <td class="statcard red">
                                    <span class="statarrow">&#8599;</span>
                                    <span class="staticon">&#9906;</span>
                                    <div>
                                        <p class="statlabel"><a href="../../Controllers/categoriesIndexController.php#destinationform">Destinations</a></p>
                                        <p class="statnumber">15</p>
                                    </div>
                                </td>
                            </tr>
                        </table>
                    </td>
                </tr>

                <tr>
                    <td>
                        <table id="cardstable">
                            <tr>
                                <td>
                                    <fieldset id="performance">
                                        <legend>Performance</legend>
                                        <p>Bookings Overview</p>
                                        <table id="performancetable">
                                            <tr>
                                                <td>Total Bookings</td>
                                                <td>589</td>
                                            </tr>
                                            <tr>
                                                <td>Approved</td>
                                                <td>177</td>
                                            </tr>
                                            <tr>
                                                <td>Pending</td>
                                                <td>100</td>
                                            </tr>
                                            <tr>
                                                <td>Completed</td>
                                                <td>312</td>
                                            </tr>
                                        </table>
                                    </fieldset>
                                </td>

                                <td>
                                    <fieldset id="popularplaces">
                                        <legend>Popular Places</legend>
                                        <p>Top Destinations</p>
                                        <ol id="toplist">
                                            <li>Bali Adventure<span>200 bookings</span></li>
                                            <li>Switzerland<span>156 bookings</span></li>
                                            <li>Thailand<span>105 bookings</span></li>
                                        </ol>
                                    </fieldset>
                                </td>

                                <td>
                                    <fieldset id="distribution">
                                        <legend>Distribution</legend>
                                        <p>Bookings by Status</p>
                                        <div id="donut"><span>589</span></div>
                                        <ul id="legend">
                                            <li><span class="dot pendingdot"></span>Pending (17%)</li>
                                            <li><span class="dot approveddot"></span>Approved (30%)</li>
                                            <li><span class="dot completeddot"></span>Completed (53%)</li>
                                        </ul>
                                    </fieldset>
                                </td>
                            </tr>
                        </table>
                    </td>
                </tr>
            </table>
        </div>

        <script src="../JS/travel_data.js"></script>
        <script src="../JS/dashboard.js"></script>
    </body>
</html>
