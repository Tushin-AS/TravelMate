<?php 
    session_start();
?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="stylesheet" href="/CSS/style_common_dash.css">
        <link rel="stylesheet" href="/CSS/style_categories.css">
        <link rel="icon" type="image/png" href="/Images/visa_logo.svg">
        <title>Categories &amp; Destinations</title>
    </head>

    <body>
        <!-- Sidebar -->
        <div id="dashboardoption">
            <div id="brand">
                <h1 id="logo">T</h1>
                <h4 id="logo2">TravelMate</h4>
            </div>

            <ul id="dashboardlist">
                <li><a href="admin_page.html">Dashboard</a></li>
                <li><a href="admin_page.html#userstatus">Users</a></li>
                <li class="active"><a href="category_page.html">Categories</a></li>
                <li><a href="#destinationform">Destinations</a></li>
                <li><a href="#">Analytics</a></li>
                <li><a href="account_page.html">Profile</a></li>
                <li><a href="login_page.html">Logout</a></li>
            </ul>

            <div id="sidebaruser">
                <span class="avatar">A</span>
                <div>
                    <p id="sidebarname">Admin</p>
                    <p id="sidebarstatus">Online</p>
                </div>
            </div>
        </div>

        <!-- Top header -->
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

        <!-- Main content -->
        <div id="maincontent">
            <table id="layouttable">
                <!-- Row 1: Add / Edit forms -->
                <tr>
                    <td>
                        <table class="twocol">
                            <tr>
                                <!-- Add / Edit Category -->
                                <td>
                                    <fieldset id="categoryform">
                                        <legend>Travel Classification</legend>
                                        <p>Add / Edit Category</p>
                                        <form onsubmit="return checkCategory(this);" novalidate>
                                            <label for="category_name">Category Name</label>
                                            <span id="error1" class="error"></span>
                                            <input type="text" id="category_name" name="category_name" placeholder="Enter category name">

                                            <input type="submit" class="btnfull" value="Save Category">
                                            <p id="categorymessage" class="formmessage"></p>
                                        </form>
                                    </fieldset>
                                </td>

                                <!-- Add / Edit Destination -->
                                <td>
                                    <fieldset id="destinationform">
                                        <legend>Travel Locations</legend>
                                        <p>Add / Edit Destination</p>
                                        <form onsubmit="return checkDestination(this);" novalidate>
                                            <label for="destination_name">Destination Name</label>
                                            <span id="error2" class="error"></span>
                                            <input type="text" id="destination_name" name="destination_name" placeholder="Enter destination name">

                                            <label for="country">Country</label>
                                            <span id="error3" class="error"></span>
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

                <!-- Row 2: Lists -->
                <tr>
                    <td>
                        <table class="twocol">
                            <tr>
                                <!-- Category List -->
                                <td>
                                    <fieldset id="categorylist">
                                        <legend>Existing Categories</legend>
                                        <p>Category List</p>
                                        <table class="datatable">
                                            <tr>
                                                <th>Category</th>
                                                <th>Action</th>
                                            </tr>
                                            <tr>
                                                <td>Adventure</td>
                                                <td><a href="#" class="actionlink">Edit</a></td>
                                            </tr>
                                            <tr>
                                                <td>Eco-Tour</td>
                                                <td><a href="#" class="actionlink">Edit</a></td>
                                            </tr>
                                            <tr>
                                                <td>City Tour</td>
                                                <td><a href="#" class="actionlink">Edit</a></td>
                                            </tr>
                                        </table>
                                    </fieldset>
                                </td>

                                <!-- Destination List -->
                                <td>
                                    <fieldset id="destinationlist">
                                        <legend>Existing Destinations</legend>
                                        <p>Destination List</p>
                                        <table class="datatable">
                                            <tr>
                                                <th>Destination</th>
                                                <th>Country</th>
                                                <th>Action</th>
                                            </tr>
                                            <tr>
                                                <td>Bali</td>
                                                <td>Indonesia</td>
                                                <td><a href="#" class="actionlink">Edit</a></td>
                                            </tr>
                                            <tr>
                                                <td>Swiss Alps</td>
                                                <td>Switzerland</td>
                                                <td><a href="#" class="actionlink">Edit</a></td>
                                            </tr>
                                            <tr>
                                                <td>Phuket</td>
                                                <td>Thailand</td>
                                                <td><a href="#" class="actionlink">Edit</a></td>
                                            </tr>
                                        </table>
                                    </fieldset>
                                </td>
                            </tr>
                        </table>
                    </td>
                </tr>
            </table>
        </div>

        <script src="/JS/validate_categories.js"></script>
    </body>
</html>