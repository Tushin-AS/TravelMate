// Sidebar
let sidebar = document.getElementById("dashboardlist");
let menu = sidebar.getElementsByTagName("a");
let currentItem = sidebar.getElementsByClassName("active")[0];

function highlightMenu() {
    let activeItem = currentItem;

    for (let i = 0; i < menu.length; i++) {
        let item = menu[i].parentElement;
        item.className = "";

        if (location.hash !== "" && menu[i].hash === location.hash) {
            activeItem = item;
        }
    }

    activeItem.className = "active";
}

highlightMenu();
window.onhashchange = highlightMenu;

if (location.search === "?from=manager") {
    menu[0].href = "../../Controllers/managerDashIndexController.php";
}


//User role and welcome message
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


// Clear old messages when the user edits a field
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


//Adda booking at the top of the table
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


// Recent bookings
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


//Dashboard totals
function setStat(color, value) {

    let table = document.getElementById("statstable");
    let card = table.getElementsByClassName(color)[0];

    card.getElementsByClassName("statnumber")[0].textContent = value;
}


// Each list starts with3 sample entries
let packageChange = packages.length - 3;


//Manager dashboard
if (managerPage) {

    setStat("blue", 34 + packageChange);
    setStat("green", 56 + bookings.length);
    setStat("red", 12 + bookings.length);
}


// Admin dashboard
if (document.getElementById("performance")) {

    let total = 589 + bookings.length;
    let pending = 100 + bookings.length;

    setStat("teal", 12 + (categories.length - 3));
    setStat("red", 15 + (destinations.length - 3));
    setStat("orange", 24 + packageChange);
    setStat("green", total);


    //Bookings overview
    let rows = document.getElementById("performancetable").rows;

    rows[0].cells[1].textContent = total;
    rows[2].cells[1].textContent = pending;


    //Booking percentages
    let pendingPercent = Math.round(100 * pending / total);
    let approvedPercent = Math.round(100 * 177 / total);
    let completedPercent = 100 - pendingPercent - approvedPercent;


    //Chart labels
    let legend = document.getElementById("legend").children;

    legend[0].lastChild.textContent = "Pending (" + pendingPercent + "%)";
    legend[1].lastChild.textContent = "Approved (" + approvedPercent + "%)";
    legend[2].lastChild.textContent = "Completed (" + completedPercent + "%)";


    //Donut chart
    let donut = document.getElementById("donut");

    let blueEnd = pendingPercent + "%";
    let orangeEnd = (pendingPercent + approvedPercent) + "%";

    donut.firstElementChild.textContent = total;

    donut.style.background = "conic-gradient(#3b82f6 0 " + blueEnd +
        ", #f97316 " + blueEnd + " " + orangeEnd +
        ", #10b981 " + orangeEnd + " 100%)";
}