<?php
    session_start();
?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="stylesheet" href="../CSS/style_common_dash.css">
        <link rel="stylesheet" href="../CSS/style_review.css">
        <link rel="icon" type="image/svg+xml" href="../Images/visa_logo.svg">
        <title>Reviews</title>
    </head>

    <body>
        <div id="dashboardoption">
            <div id="brand">
                <h1 id="logo">T</h1>
                <h4 id="logo2"><a href="../../Controllers/homeIndexController.php">TravelMate</a></h4>
            </div>

            <ul id="dashboardlist">
                <li><a href="../../Controllers/touristIndexController.php">Dashboard</a></li>
                <li><a href="../../Controllers/touristIndexController.php#searchcard">Search Tours</a></li>
                <li><a href="../../Controllers/tour_bookingIndexController.php">My Bookings</a></li>
                <li class="active"><a href="../../Controllers/reviewIndexController.php">Reviews</a></li>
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
                <h3>Reviews</h3>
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
                        <fieldset id="reviewcard">
                            <legend>Share Your Experience</legend>
                            <p>Submit Review</p>
                            <!--Form-->
                            <form action="../../Controllers/reviewController.php" onsubmit="return checkReview(this);" novalidate>
                                <label for="completed_package">Completed Package</label>
                                <span id="error1" class="error"></span>
                                <select id="completed_package" name="completed_package">
                                    <option value="">Select completed package</option>
                                    <option value="bali">Bali Adventure</option>
                                </select>

                                <label for="rating">Rating</label>
                                <span id="error2" class="error"></span>
                                <select id="rating" name="rating">
                                    <option value="">Select rating (1-5)</option>
                                    <option value="1">1</option>
                                    <option value="2">2</option>
                                    <option value="3">3</option>
                                    <option value="4">4</option>
                                    <option value="5">5</option>
                                </select>

                                <label for="comment">Comment</label>
                                <span id="error3" class="error"></span>
                                <textarea id="comment" name="comment" rows="4" placeholder="Write your experience..."></textarea>

                                <input type="submit" class="btnfull" value="Submit Review">
                                <p id="reviewmessage" class="formmessage"></p>
                            </form>
                        </fieldset>
                    </td>
                </tr>
                <tr id="reviewlist" hidden>
                    <td>
                        <fieldset>
                            <legend>Your Activity</legend>
                            <p>My Reviews</p>
                            <table class="datatable">
                                <thead>
                                    <tr>
                                        <th>Package</th>
                                        <th>Rating</th>
                                        <th>Comment</th>
                                    </tr>
                                </thead>
                                <tbody id="reviewTable"></tbody>
                            </table>
                        </fieldset>
                    </td>
                </tr>
            </table>
        </div>

        <script src="../JS/travel_data.js"></script>
        <script src="../JS/dashboard.js"></script>
        <script src="../JS/validate_review.js"></script>
    </body>
</html>
