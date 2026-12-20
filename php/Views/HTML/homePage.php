<?php
    session_start();
?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="stylesheet" href="../CSS/style_home.css">
        <link rel="icon" type="image/svg+xml" href="../Images/visa_logo.svg">
        <title>HOME | TravelMate</title>
    </head>
    <body>
        <!-- Top thin bar -->
        <div id="topbar">
            <span id="topname">TravelMate Tour Management System</span>
            <span id="toplinks">
                <a href="../../Controllers/loginIndexController.php">Login</a>
                <a href="../../Controllers/registrationIndexController.php">Register</a>
                <a href="../../Controllers/forgetpasswordIndexController.php">Forgot Password</a>
            </span>
        </div>

        <!-- Blue navigation bar -->
        <table id="titlebar">
            <tr>
                <td><a href="../../Controllers/touristIndexController.php#populartours">Tours</a></td>
                <td><a href="#titlebar" onclick="alert('TravelMate helps you find tours, manage packages and request bookings.'); return false;">About</a></td>
                <th>
                    <h1><a href="../../Controllers/homeIndexController.php">T</a></h1>
                </th>
                <td><a href="#titlebar" onclick="alert('Contact information has not been added yet.'); return false;">Contact</a></td>
                <td><a href="#titlebar" onclick="alert('Choose Login to open your dashboard, or Tours to browse available trips.'); return false;">Help</a></td>
                <td><a href="../../Controllers/loginIndexController.php">Login</a></td>
            </tr>
        </table>

        <!-- Hero slider -->
        <div id="hero">
            <input type="button" id="prevbtn" class="arrowbtn" value="&#10094;" title="Previous">
            <div id="herotext">
                <h2 id="slidetitle">EXPLORE</h2>
                <p id="slidesub">WITHOUT LIMITS</p>
            </div>
            <input type="button" id="nextbtn" class="arrowbtn" value="&#10095;" title="Next">
        </div>

        <!-- Important links strip -->
        <table id="linkstrip">
            <tr>
                <th>Important Links</th>
                <td><a href="../../Controllers/touristIndexController.php#populartours">Popular<br>Tours</a></td>
                <td><a href="../../Controllers/registrationIndexController.php">Create<br>Account</a></td>
                <td><a href="../../Controllers/loginIndexController.php">Traveler<br>Login</a></td>
                <td><a href="../../Controllers/forgetpasswordIndexController.php">Reset<br>Password</a></td>
            </tr>
        </table>

        <!-- Destinations -->
        <div id="destinations">
            <h3>Popular Destinations</h3>
            <table id="destinationtable">
                <tr>
                    <td><span class="place bali">Bali</span></td>
                    <td><span class="place swiss">Switzerland</span></td>
                    <td><span class="place thai">Thailand</span></td>
                    <td><span class="place maldives">Maldives</span></td>
                    <td><span class="place japan">Japan</span></td>
                </tr>
            </table>
        </div>

        <!-- Footer -->
        <div id="footer">
            <table id="footertable">
                <tr>
                    <td id="footerbrand">
                        <span id="footerlogo">T</span>
                        <p>TravelMate</p>
                        <p class="small">Trusted travel, thoughtfully managed.</p>
                    </td>
                    <td>
                        <h4>Contact</h4>
                        <p class="small">E-mail Us</p>
                        <p>info@travelmate.example</p>
                    </td>
                    <td>
                        <h4>Become a Traveler</h4>
                        <p><a href="../../Controllers/registrationIndexController.php">Register</a></p>
                        <p><a href="../../Controllers/loginIndexController.php">Login</a></p>
                        <p><a href="../../Controllers/forgetpasswordIndexController.php">Forgot Password</a></p>
                    </td>
                    <td>
                        <h4>Explore</h4>
                        <p><a href="../../Controllers/touristIndexController.php#populartours">Popular Tours</a></p>
                    </td>
                </tr>
            </table>
            <p id="copyright">&copy; 2026 TravelMate. All rights reserved.</p>
        </div>

        <script src="../JS/travel_data.js"></script>
        <script>
            const slides = [
                ["EXPLORE", "WITHOUT LIMITS"],
                ["DISCOVER", "REMARKABLE PLACES"],
                ["TRAVEL", "THOUGHTFULLY MANAGED"]
            ];
            let current = 0;

            function showSlide(n) {
                current = (n + slides.length) % slides.length;
                document.getElementById("slidetitle").textContent = slides[current][0];
                document.getElementById("slidesub").textContent = slides[current][1];
            }

            document.getElementById("prevbtn").onclick = function () { showSlide(current - 1); };
            document.getElementById("nextbtn").onclick = function () { showSlide(current + 1); };

            // Change slide automatically every 5 seconds
            setInterval(function () { showSlide(current + 1); }, 5000);
        </script>
    </body>
</html>
