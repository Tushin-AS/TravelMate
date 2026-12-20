function selectMenu(id) {
    let item = document.getElementById(id);
    document.getElementById("dashboardItem").className = "";
    item.className = "active";
    document.getElementById("pageTitle").textContent = item.textContent;
    document.title = item.textContent;
}

// Manager
if (document.getElementById("actionsRow")) {
    if (location.search == "?page=bookings") {
        selectMenu("recentbookingsMenu");
        document.getElementById("statsRow").hidden = true;
        document.getElementById("actionsRow").hidden = true;
        document.getElementById("viewAllBookings").hidden = true;
    } else if (location.search == "?page=reports") {
        selectMenu("statstableMenu");
        document.getElementById("bookingsRow").hidden = true;
        document.getElementById("actionsRow").hidden = true;
    }
}

// Tour guide
if (document.getElementById("assignedscheduleMenu")) {
    if (location.search == "?page=schedule") {
        selectMenu("assignedscheduleMenu");
        document.getElementById("guideTools").hidden = true;
    } else if (location.search == "?page=status") {
        selectMenu("managetripMenu");
        document.getElementById("scheduleRow").hidden = true;
        document.getElementById("rightcolumn").hidden = true;
    } else if (location.search == "?page=guidelines") {
        selectMenu("guidelinesMenu");
        document.getElementById("scheduleRow").hidden = true;
        document.getElementById("leftcolumn").hidden = true;
    }
}

// Admin
if (document.getElementById("performanceMenu") && location.search == "?page=analytics") {
    selectMenu("performanceMenu");
    document.getElementById("statsRow").hidden = true;
}

// Tourist
if (document.getElementById("searchcardMenu") && location.search == "?page=search") {
    selectMenu("searchcardMenu");
    document.getElementById("bookingsRow").hidden = true;
}

let sidebarName = document.getElementById("sidebarname").textContent;
let role = "tourist";

if (sidebarName === "Admin" || location.search === "?role=admin") {
    role = "admin";
} else if (sidebarName === "Agency Manager" || location.search === "?role=manager") {
    role = "manager";
} else if (sidebarName === "Tour Guide" || location.search === "?role=guide") {
    role = "guide";
}

let profileKey = "profile_" + role + "_" + userEmail;
let profileName = getValue(profileKey + "_name");

if (profileName) {
    document.getElementById("welcomename").textContent = "Hi, " + profileName;
}

document.oninput = function (event) {

    let field = event.target;
    let error = field.previousElementSibling;

    if (error && error.className === "error") {
        error.textContent = "";
    }

    if (field.form) {
        let message = field.form.getElementsByClassName("formmessage")[0];

        if (message) {
            message.textContent = "";
        }
    }
};
function showBooking(table, booking, manager) {

    let row = table.insertRow(0);
    let amount = priceText(booking.amount);
    let status = '<span class="status pending">Pending</span>';

    if (manager) {
        row.insertCell().textContent = booking.customer;
    }

    row.insertCell().textContent = booking.name;
    row.insertCell().textContent = booking.date;

    if (manager) {
        row.insertCell().textContent = amount;
        row.insertCell().innerHTML = status;
    } else {
        row.insertCell().innerHTML = status;
        row.insertCell().textContent = amount;
    }
}
let recent = document.getElementById("recentbookings");
let managerPage = document.getElementById("actionbuttons") !== null;

if (recent) {

    let table = recent.getElementsByTagName("tbody")[0];

    for (let i = 0; i < bookings.length; i++) {

        if (managerPage || bookings[i].email === userEmail) {
            showBooking(table, bookings[i], managerPage);
        }
    }
}

function setStat(color, value) {

    let table = document.getElementById("statstable");
    let card = table.getElementsByClassName(color)[0];

    card.getElementsByClassName("statnumber")[0].textContent = value;
}


let packageChange = packages.length - 3;


if (managerPage) {

    setStat("blue", 34 + packageChange);
    setStat("green", 56 + bookings.length);
    setStat("red", 12 + bookings.length);
}

if (document.getElementById("performance")) {

    let total = 589 + bookings.length;
    let pending = 100 + bookings.length;

    setStat("teal", 12 + (categories.length - 3));
    setStat("red", 15 + (destinations.length - 3));
    setStat("orange", 24 + packageChange);
    setStat("green", total);


    let rows = document.getElementById("performancetable").rows;

    rows[0].cells[1].textContent = total;
    rows[2].cells[1].textContent = pending;


    let pendingPercent = Math.round(100 * pending / total);
    let approvedPercent = Math.round(100 * 177 / total);
    let completedPercent = 100 - pendingPercent - approvedPercent;



    let legend = document.getElementById("legend").children;

    legend[0].lastChild.textContent = "Pending (" + pendingPercent + "%)";
    legend[1].lastChild.textContent = "Approved (" + approvedPercent + "%)";
    legend[2].lastChild.textContent = "Completed (" + completedPercent + "%)";



    let donut = document.getElementById("donut");

    let blueEnd = pendingPercent + "%";
    let orangeEnd = (pendingPercent + approvedPercent) + "%";

    donut.firstElementChild.textContent = total;

    donut.style.background = "conic-gradient(#3b82f6 0 " + blueEnd +
        ", #f97316 " + blueEnd + " " + orangeEnd +
        ", #10b981 " + orangeEnd + " 100%)";
}