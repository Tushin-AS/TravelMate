<?php 
    session_start();
?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="stylesheet" href="../CSS/style_reg.css">
        <link rel="icon" type="image/svg+xml" href="../../../Images/visa_logo.svg">
        <title>Registration</title>
    </head>

    <body>
        <table>
            <tr>
                <td id="leftregister">
                    <fieldset>
                        <h1 id="logo"><span>T</span></h1>
                        <h3 id="logo2"><span>TravelMate</span></h3>
                        <div id="intro1">
                        <p>EXPLORE WITHOUT LIMITS</p>
                        <h1>Your journey<br>starts here</h1>
                        <p>Discover remarkable places and create memories that last a lifetime.</p>
                        <p>Trusted travel, thoughtfully managed.</p>
                        </div>
                    </fieldset>
                </td>

                <td id ="rightregister">
                    <form action="../../Controllers/regController.php" method="post" onsubmit="return validateReg(this);" novalidate>
                        <fieldset>
                            <div id="register11">
                            <p id="welcome">Welcome To TravelMate</p>
                            <h1>REGISTRATION</h1>
                            <p>Create your account to get started.</p>
                            <label for="first_name">First Name</label>
                            <br>
                            <input type="text" id="first_name" name="first_name" placeholder="First Name"
                                value="<?php echo htmlspecialchars($_SESSION['first_name'] ?? ""); ?>">
                            <br>
                            <label for="last_name">Last Name</label>
                            <br>
                            <input type="text" id="last_name" name="last_name" placeholder="Last Name"
                                value="<?php echo htmlspecialchars($_SESSION['last_name'] ?? ""); ?>">
                            <br>
                            <label for="user_mail">Email</label>
                            <br>
                            <input type="email" id="user_mail" name="user_mail" placeholder="Email"
                                value="<?php echo htmlspecialchars($_SESSION['user_mail'] ?? ""); ?>">
                            <br>
                            <label for="user_password">Password</label>
                            <br>
                            <input type="password" id="user_password" name="user_password" placeholder="Enter Password">
                            <br>
                            <label for="confirm_password">Confirm Password</label>
                            <br>
                            <input type="password" id="confirm_password" name="confirm_password" placeholder="Confirm Password">
                            <br>
                            <label for="role">Role</label>
                            <br>
                            <select name="role" id="role">
                                <option value="">Select Role</option>
                                <option value="Staff" <?php echo (($_SESSION['role'] ?? "") === "Staff") ? "selected" : ""; ?>>Staff</option>
                                <option value="Traveler" <?php echo (($_SESSION['role'] ?? "") === "Traveler") ? "selected" : ""; ?>>Traveler</option>
                            </select>
                            <br>
                            <input type="submit" value="Register">
                            <!-- php error messages -->
                            <?php
                                if (!empty($_SESSION['globalErrMsg'])) {
                                    echo "<p>" . htmlspecialchars($_SESSION['globalErrMsg']) . "</p>";
                                    unset($_SESSION['globalErrMsg']);
                                }
                            ?>
                            <p id="alreadyaccount">Already have an account?</p>
                            <a href="login_page.php">Login Here</a>
                            </div>
                        </fieldset>
                    </form>
                </td>
            </tr>
        </table>

        <script src="../JS/validation_reg.js"></script>
    </body>
</html>