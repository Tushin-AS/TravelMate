<?php
    session_start();
    $fromManager = isset($_GET["from"]) && $_GET["from"] === "manager";

    if ($fromManager) {
        $title = "Guide Schedule";
        $roleName = "Agency Manager";
        $initial = "M";
        $name = "Manager";
        $schedule = "Assigned Schedule";
    } else {
        $title = "Tour Guide Dashboard";
        $roleName = "Tour Guide";
        $initial = "G";
        $name = "Guide";
        $schedule = "My Assigned Schedule";
    }
?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="stylesheet" href="../CSS/style_common_dash.css">
        <link rel="stylesheet" href="../CSS/style_guide_dash.css">
        <link rel="icon" type="image/svg+xml" href="../Images/visa_logo.svg">
        <title><?php echo $title; ?></title>
    </head>

    <body>
       
        <div id="dashboardoption">
            <div id="brand">
                <h1 id="logo">T</h1>
                <h4 id="logo2"><a href="../../Controllers/homeIndexController.php">TravelMate</a></h4>
            </div>

            <ul id="dashboardlist">
                <?php if ($fromManager) { ?>
                    <li><a href="../../Controllers/managerDashIndexController.php">Dashboard</a></li>
                    <li><a href="../../Controllers/manage_packageIndexController.php">Manage Packages</a></li>
                    <li><a href="../../Controllers/managerDashIndexController.php#recentbookings">Bookings</a></li>
                    <li class="active"><a href="../../Controllers/tourguideIndexController.php?from=manager#assignedschedule">Guide Schedule</a></li>
                    <li><a href="../../Controllers/managerDashIndexController.php#statstable">Reports</a></li>
                    <li><a href="../../Controllers/settingsIndexController.php?role=manager">Profile</a></li>
                <?php } else { ?>
                    <li id="dashboardItem" class="active"><a href="../../Controllers/tourguideIndexController.php">Dashboard</a></li>
                    <li id="assignedscheduleMenu"><a href="#assignedschedule">My Schedule</a></li>
                    <li id="managetripMenu"><a href="#managetrip">Upload Status</a></li>
                    <li id="guidelinesMenu"><a href="#guidelines">Guidelines</a></li>
                    <li><a href="../../Controllers/settingsIndexController.php?role=guide">Profile</a></li>
                <?php } ?>
                <li><a href="../../Controllers/logoutController.php">Logout</a></li>
            </ul>

            <div id="sidebaruser">
                <span class="avatar"><?php echo $initial; ?></span>
                <div>
                    <p id="sidebarname"><?php echo $roleName; ?></p>
                    <p id="sidebarstatus">Online</p>
                </div>
            </div>
        </div>

        <div class="header">
            <div id="headertitle">
                <h4>Overview</h4>
                <h3 id="pageTitle"><?php echo $title; ?></h3>
            </div>
            <div id="headeruser">
                <input type="button" id="notifybtn" value="&#9776;" title="Notifications">
                <span class="avatar"><?php echo $initial; ?></span>
                <div>
                    <p id="welcometext">Welcome back</p>
                    <p id="welcomename">Hi, <?php echo $name; ?></p>
                </div>
            </div>
        </div>

        <div id="maincontent">
            <table id="layouttable">
                <tr id="scheduleRow">
                    <td colspan="2">
                        <fieldset id="assignedschedule">
                            <legend>Upcoming Work</legend>
                            <p><?php echo $schedule; ?></p>
                            <table class="datatable">
                                <thead>
                                    <tr>
                                        <th>Package</th>
                                        <th>Date</th>
                                        <th>Tourists</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody id="scheduleTable">
                                    <tr>
                                        <td>Bali Adventure</td>
                                        <td>12 May 2024</td>
                                        <td>12</td>
                                        <td><span id="tripStatus0" class="status inprogress">In Progress</span></td>
                                    </tr>
                                    <tr>
                                        <td>Switzerland Trip</td>
                                        <td>10 Jun 2024</td>
                                        <td>15</td>
                                       <td><span id="tripStatus1" class="status scheduled">Scheduled</span></td>
                                    </tr>
                                    <tr>
                                        <td>Thailand Explorer</td>
                                        <td>22 Jun 2024</td>
                                        <td>10</td>
                                       <td><span id="tripStatus2" class="status scheduled">Scheduled</span></td>
                                    </tr>
                                </tbody>
                            </table>
                        </fieldset>
                    </td>
                </tr>

                <?php if ($fromManager) { ?>
                <tr id="guideTools" hidden>
                <?php } else { ?>
                <tr id="guideTools">
                <?php } ?>
                    <td id="leftcolumn">
                        <fieldset id="managetrip">
                            <legend>Manage Trip</legend>
                            <p>Update Tour Status</p>
                            <!--Form-->
                            <form action="../../Controllers/updateStatusController.php" onsubmit="return updateStatus(this);" novalidate>
                                <label for="sel_p">Packages</label>
                                <span id="error1" class="error"></span>
                                <select name="sel_p" id="sel_p">
                                    <option value="">Select Package</option>
                                    <option value="bali">Bali Adventure</option>
                                    <option value="switzerland">Switzerland Trip</option>
                                    <option value="thailand">Thailand Explorer</option>
                                </select>

                                <label for="status">Status</label>
                                <span id="error2" class="error"></span>
                                <select name="status" id="status">
                                    <option value="">Select Status</option>
                                    <option value="scheduled">Scheduled</option>
                                    <option value="inprogress" >In Progress</option>
                                    <option value="completed">Completed</option>
                                    <option value="delayed">Delayed</option>
                                </select>
                                <input type="submit" id="updatebtn" value="Update Status">
                                <p class="formmessage" id="statusmessage"></p>
                            </form>
                        </fieldset>
                    </td>

                    <td id="rightcolumn">
                        <fieldset id="guidelines">
                            <legend>Important Information</legend>
                            <p>Guidelines</p>
                            <input type="button" id="addnotebtn" value="Add Note" onclick="addNote()">
                            <table class="datatable">
                                <thead>
                                    <tr>
                                        <th>Note</th>
                                        <th>Date</th>
                                    </tr>
                                </thead>
                                <tbody id="noteTable">
                                    <tr>
                                        <td>Bali Adventure - Meeting at 8:00 AM</td>
                                        <td>12 May 2024</td>
                                    </tr>
                                    <tr>
                                        <td>Switzerland Trip - Carry warm clothes.</td>
                                        <td>10 Jun 2024</td>
                                    </tr>
                                    <tr>
                                        <td>Thailand Explorer - Bring travel docs.</td>
                                        <td>22 Jun 2024</td>
                                    </tr>
                                </tbody>
                            </table>
                        </fieldset>
                    </td>
                </tr>
            </table>
        </div>

        <script src="../JS/travel_data.js"></script>
        <script src="../JS/dashboard.js"></script>
        <script src="../JS/update_guide_status.js"></script>
    </body>
</html>
