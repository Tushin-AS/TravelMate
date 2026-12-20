<?php
    session_start();
?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="stylesheet" href="../CSS/style_common_dash.css">
        <link rel="stylesheet" href="../CSS/style_account_settings.css">
        <link rel="icon" type="image/svg+xml" href="../Images/visa_logo.svg">
        <title>Account Settings</title>
    </head>

    <body>
        <div id="dashboardoption">
            <div id="brand">
                <h1 id="logo">T</h1>
                <h4 id="logo2"><a href="../../Controllers/homeIndexController.php">TravelMate</a></h4>
            </div>

            <ul id="dashboardlist">
                <li class="active" id="profileItem"><a id="profileLink" href="../../Controllers/settingsIndexController.php">Profile</a></li>
                <li><a href="../../Controllers/logoutController.php">Logout</a></li>
            </ul>

            <div id="sidebaruser">
                <span class="avatar" id="sidebarAvatar">T</span>
                <div>
                    <p id="sidebarname">Tourist</p>
                    <p id="sidebarstatus">Online</p>
                </div>
            </div>
        </div>

        <div class="header">
            <div id="headertitle">
                <h4>Overview</h4>
                <h3>Account Settings</h3>
            </div>
            <div id="headeruser">
                <input type="button" id="notifybtn" value="&#9776;" title="Notifications">
                <span class="avatar" id="headerAvatar">T</span>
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
                        <fieldset id="accountwrapper">
                            <legend>Your Account</legend>
                            <p>Manage your personal information and password</p>

                            <table id="accounttable">
                                <tr>
        
                                    <td>
                                        <fieldset id="personalinfo">
                                            <legend>Personal Information</legend>
                                            <p>Update Profile</p>
                                            <!--Form-->
                                            <form action="../../Controllers/updateProfileController.php" onsubmit="return updateProfile(this);" novalidate>
                                                <label for="full_name">Full Name</label>
                                                <span id="error1" class="error"></span>
                                                <input type="text" id="full_name" name="full_name" placeholder="Name">

                                                <label for="user_mail">Email</label>
                                                <span id="error2" class="error"></span>
                                                <input type="email" id="user_mail" name="user_mail" placeholder="tourist@example.com">

                                                <label for="phone">Phone (Optional)</label>
                                                <span id="error3" class="error"></span>
                                                <input type="tel" id="phone" name="phone" placeholder="Enter phone number">

                                                <input type="submit" value="Update Profile">
                                                <p class="formmessage" id="profilemessage"></p>
                                            </form>
                                        </fieldset>
                                    </td>

                            
                                    <td>
                                        <fieldset id="changepassword">
                                            <legend>Account Security</legend>
                                            <p>Change Password</p>
                                            <!--Form-->
                                            <form action="../../Controllers/updatePasswordController.php" onsubmit="return updatePassword(this);" novalidate>
                                                <label for="current_password">Current Password</label>
                                                <span id="error4" class="error"></span>
                                                <input type="password" id="current_password" name="current_password" placeholder="Enter current password">

                                                <label for="new_password">New Password</label>
                                                <span id="error5" class="error"></span>
                                                <input type="password" id="new_password" name="new_password" placeholder="Enter new password">

                                                <label for="confirm_password">Confirm New Password</label>
                                                <span id="error6" class="error"></span>
                                                <input type="password" id="confirm_password" name="confirm_password" placeholder="Confirm new password">

                                                <input type="submit" value="Update Password">
                                                <p class="formmessage" id="passwordmessage"></p>
                                            </form>
                                        </fieldset>
                                    </td>
                                </tr>
                            </table>
                        </fieldset>
                    </td>
                </tr>
            </table>
        </div>
        <script src="../JS/travel_data.js"></script>
        <script src="../JS/dashboard.js"></script>
        <script src="../JS/update_profile.js"></script>
    </body>
</html>