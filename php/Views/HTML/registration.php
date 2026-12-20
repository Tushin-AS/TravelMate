<?php
    session_start();
?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="stylesheet" href="../CSS/style_reg.css">
        <link rel="icon" type="image/svg+xml" href="../Images/visa_logo.svg">
        <title>Registration</title>
    </head>

    <body>
        <table>
            <tr>
                <td id="leftregister">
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

                <td id ="rightregister">
                    <!--Form-->
                    <form action="../../Controllers/registrationController.php" method="post" onsubmit="return validateReg(this);" novalidate>
                        <fieldset>
                            <div id="register11">
                            <p id="welcome">Welcome To TravelMate</p>
                            <h1>REGISTRATION</h1>
                            <p>Create your account to get started.</p>
                            <label for="first_name">First Name</label>
                            <br>
                            <span class="error" id="error1"></span>
                            <input type="text" id="first_name" name="first_name" placeholder="First Name">
                            <br>
                            <label for="last_name">Last Name</label>
                            <br>
                            <span class="error" id="error2"></span>
                            <input type="text" id="last_name" name="last_name" placeholder="Last Name">
                            <br>
                            <label for="user_mail">Email</label>
                            <br>
                            <span class="error" id="error3"></span>
                            <input type="email" id="user_mail" name="user_mail" placeholder="Email">
                            <br>
                            <label for="user_password">Password</label>
                            <br>
                            <span class="error" id="error4"></span>
                            <input type="password" id="user_password" name="user_password" placeholder="Enter Password">
                            <br>
                            <label for="confirm_password">Confirm Password</label>
                            <br>
                            <span class="error" id="error5"></span>
                            <input type="password" id="confirm_password" name="confirm_password" placeholder="Confirm Password">
                            <br>
                            <label for="role">Role</label>
                            <br>
                            <span class="error" id="error6"></span>
                            <select name="role" id="role">
                                <option value="">Select Role</option>
                                <option value="manager">Manager</option>
                                <option value="guide">Guide</option>
                                <option value="tourist">Tourist</option>
                            </select>
                            <br>
                            <input type="submit" value="Register">
                            <p id="alreadyaccount">Already have an account?</p>
                            <a href="../../Controllers/loginIndexController.php" >Login Here</a>
                            </div>
                        </fieldset>
                    </form>
                </td>
            </tr>
        </table>

        <script src="../JS/travel_data.js"></script>
        <script src="../JS/validation_reg.js"></script>
    </body>
</html>
