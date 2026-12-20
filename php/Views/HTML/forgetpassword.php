<?php
    session_start();
?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="stylesheet" href="../CSS/style_forgot.css">
        <link rel="icon" type="image/svg+xml" href="../Images/visa_logo.svg">
        <title>Forgot Password</title>
    </head>

    <body>
        <table>
            <tr>
                <td id="leftforgot">
                    <div id="leftpanel">
                        <h1 id="logo"><span>T</span></h1>
                        <h3 id="logo2"><a href="../../Controllers/homeIndexController.php">TravelMate</a></h3>
                        <div id="intro1">
                            <p id="tagline">EXPLORE WITHOUT LIMITS</p>
                            <h1>Your journey<br>starts here.</h1>
                            <p id="introtext">Discover remarkable places and create memories that last a lifetime.</p>
                        </div>
                        <p id="trusted">Trusted travel, thoughtfully managed.</p>
                    </div>
                </td>

                <td id="rightforgot">
                    <!--Form-->
                    <form method="post" action="../../Controllers/forgetController.php" onsubmit="return validateForgot(this);" novalidate>
                        <div id="forgot11">
                            <p id="welcome">Welcome To Tour Management System</p>
                            <h1>Forgot Password</h1>
                            <p id="forgottext">No worries! Enter your registered email and we’ll send you a password reset link.</p>

                            <label for="user_mail">Email</label>
                            <span id="error1" class="error"></span>
                            <input type="email" id="user_mail" name="user_mail" placeholder="Enter your email">

                            <button type="submit" id="resetbtn">
                                <span>Send Reset Link</span>
                                <span>&rarr;</span>
                            </button>
                            <p id="resetmessage"></p>

                            <p id="rememberpass">Remember your password? <a href="../../Controllers/loginIndexController.php">Login Here</a></p>
                        </div>
                    </form>
                </td>
            </tr>
        </table>

        <script src="../JS/travel_data.js"></script>
        <script src="../JS/validation_forgot.js"></script>
    </body>
</html>
