<?php
    session_start();
?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="stylesheet" href="../CSS/style_login.css">
        <link rel="icon" type="image/svg+xml" href="../Images/visa_logo.svg">
        <title>Login</title>
    </head>

    <body>
        <table>
            <tr>
                <td id="left">
                    <fieldset>
                        <h1 id="logo"><span>T</span></h1>
                        <h3 id="logo2"><a href="../../Controllers/homeIndexController.php"><span>TravelMate</span></a></h3>
                        <div id="intro1">
                        <p>EXPLORE WITHOUT LIMITS</p>
                        <h1>Your journey<br>starts here</h1>
                        <p>Discover remarkable places and create memories that last a lifetime.</p>
                        <p>Trusted travel, thoughtfully managed.</p>
                        </div>
                    </fieldset>
                </td>
                <td id="right">
                    <!--Form-->
                    <form action="../../Controllers/loginController.php" method="post" onsubmit="return validateLogin(this);" novalidate>
                        <fieldset>
                            <div id="login11">
                            <p id="welcome">Welcome To TravelMate</p>
                            <h1>LOGIN</h1>
                            <label for="user_mail">Email</label>
                            <br>
                            <span class="error" id="error1"></span>
                            <input type="email" id="user_mail" name="user_mail" placeholder="Enter Email">
                            <br>
                            <label for="user_password">Password</label>
                            <br>
                            <span class="error" id="error2"></span>
                            <input type="password" id="user_password" name="user_password" placeholder="Enter Password">
                            <br>
                            <a id="forgetpass" href="../../Controllers/forgetpasswordIndexController.php" class="link">Forget Password?</a>
                            <br>
                            <input type="submit" value="Log-in">
                            <p>Don't have account?</p>
                            <a id="createaccount" href="../../Controllers/registrationIndexController.php" class="link">Create New Account</a>
                            </div>
                        </fieldset>
                    </form>
                </td>
            </tr>
        </table>

        <script src="../JS/travel_data.js"></script>
        <script src="../JS/validation_login.js"></script>
    </body>
</html>
