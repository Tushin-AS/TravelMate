<?php 
    session_start();
?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="stylesheet" href="/CSS/style_common_dash.css">
        <link rel="stylesheet" href="/CSS/style_tour_booking.css">
        <link rel="icon" type="image/png" href="/Images/visa_logo.svg">
        <title>My Bookings</title>
    </head>

    <body>
        <!-- Sidebar -->
        <div id="dashboardoption">
            <div id="brand">
                <h1 id="logo">T</h1>
                <h4 id="logo2">TravelMate</h4>
            </div>

            <ul id="dashboardlist">
                <li><a href="#">Dashboard</a></li>
                <li><a href="#">Search Tours</a></li>
                <li class="active"><a href="booking_page.html">My Bookings</a></li>
                <li><a href="review_page.html">Reviews</a></li>
                <li><a href="account_page.html">Profile</a></li>
                <li><a href="login.html">Logout</a></li>
            </ul>

            <div id="sidebaruser">
                <span class="avatar">T</span>
                <div>
                    <p id="sidebarname">Tourist</p>
                    <p id="sidebarstatus">Online</p>
                </div>
            </div>
        </div>

        <!-- Top header -->
        <div class="header">
            <div id="headertitle">
                <h4>Overview</h4>
                <h3>My Bookings</h3>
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

        <!-- Main content -->
        <div id="maincontent">
            <table id="layouttable">
                <!-- Booking history -->
                <tr>
                    <td>
                        <fieldset id="bookinghistory">
                            <legend>Your Activity</legend>
                            <p>My Booking History</p>
                            <table class="datatable">
                                <tr>
                                    <th>Package</th>
                                    <th>Date</th>
                                    <th>Status</th>
                                    <th>Amount</th>
                                </tr>
                                <tr>
                                    <td>Bali Adventure</td>
                                    <td>12 May 2024</td>
                                    <td><span class="status completed">Completed</span></td>
                                    <td>Tk 5000.00</td>
                                </tr>
                                <tr>
                                    <td>Swiss Alps Escape</td>
                                    <td>10 Jun 2024</td>
                                    <td><span class="status approved">Approved</span></td>
                                    <td>Tk 5000.00</td>
                                </tr>
                                <tr>
                                    <td>Thailand Explorer</td>
                                    <td>22 Jun 2024</td>
                                    <td><span class="status pending">Pending</span></td>
                                    <td>Tk 2500.00</td>
                                </tr>
                            </table>
                        </fieldset>
                    </td>
                </tr>

                <!-- Book a Tour -->
                <tr>
                    <td>
                        <fieldset id="bookcard">
                            <legend>Plan Your Trip</legend>
                            <p>Book a Tour</p>
                            <form onsubmit="return checkBooking(this);" novalidate>
                                <label for="package">Select Package</label>
                                <span id="error1" class="error"></span>
                                <select id="package" name="package">
                                    <option value="">Choose a tour package</option>
                                    <option value="bali">Bali Adventure</option>
                                    <option value="swiss">Swiss Alps Escape</option>
                                    <option value="thailand">Thailand Explorer</option>
                                </select>

                                <label for="travel_date">Travel Date</label>
                                <span id="error2" class="error"></span>
                                <input type="date" id="travel_date" name="travel_date">

                                <label for="tourist_count">Number of Tourists</label>
                                <span id="error3" class="error"></span>
                                <input type="number" id="tourist_count" name="tourist_count" min="1" placeholder="Enter number of tourists">

                                <input type="submit" value="Request Booking">
                            </form>
                        </fieldset>
                    </td>
                </tr>
            </table>
        </div>
        <script src="/JS/check_booking.js"></script>
    </body>
</html>