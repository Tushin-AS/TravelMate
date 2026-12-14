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
        <title>HOME | TravelMate</title>
    </head>
    <body>
        <table id="titlebar">
            <tr>
                <th colspan="5">
                    <h1>TravelMate</h1>
                </th>
            </tr>
            <tr>
                <td><a href="login_page.html">Login</a></td>
                <td><a href="tourist_dashboard.html#populartours">Tours</a></td>
                <td><a href="#titlebar" onclick="alert('TravelMate helps you find tours, manage packages and request bookings.'); return false;">About</a></td>
                <td><a href="#titlebar" onclick="alert('Contact information has not been added yet.'); return false;">Contact</a></td>
                <td><a href="#titlebar" onclick="alert('Choose Login to open your dashboard, or Tours to browse available trips.'); return false;">Help</a></td>
            </tr>
        </table>
        <script src="../JS/travel_data.js"></script>
    </body>
</html>
