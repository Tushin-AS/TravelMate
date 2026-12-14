function saveValue(key, value) {
    sessionStorage.setItem("travelmate_" + key, value);
}

function getValue(key) {
    return sessionStorage.getItem("travelmate_" + key);
}

function getNumber(key) {
    return Number(getValue(key));
}

//Clear only TravelMate data on refresh.
function clearTravelData() {
    let keys = Object.keys(sessionStorage);
    for (let i = 0; i < keys.length; i++) {
        if (keys[i].startsWith("travelmate_")) {
            sessionStorage.removeItem(keys[i]);
        }
    }
}

let page = performance.getEntriesByType("navigation")[0];
if (getValue("back")) {
    sessionStorage.removeItem("travelmate_back");
} else if (page && page.type === "reload") {
    clearTravelData();
}

//Show the latest changes after Back or Forward.
window.onpageshow = function (event) {
    if (event.persisted) {
        saveValue("back", "yes");
        location.reload();
    }
};

let userEmail = getValue("email") || "";

// Categories
let categories = ["Adventure", "Eco-Tour", "City Tour"];
let categoryCount = getNumber("categoryCount");
for (let i = 0; i < categoryCount; i++) {
    categories[i] = getValue("category" + i);
}

//Destinations
let destinations = [
    {name: "Bali", country: "Indonesia", label: "Bali, Indonesia", value: "bali"},
    {name: "Swiss Alps", country: "Switzerland", label: "Switzerland", value: "switzerland"},
    {name: "Phuket", country: "Thailand", label: "Thailand", value: "thailand"}
];
let destinationCount = getNumber("destinationCount");
for (let i = 0; i < destinationCount; i++) {
    let key = "destination" + i;
    destinations[i] = {
        name: getValue(key + "Name"),
        country: getValue(key + "Country"),
        label: getValue(key + "Label"),
        value: getValue(key + "Value")
    };
}

// Packages
let packageCount = getValue("packageCount");
let packages = [];

//A countof zero means all packages were deleted.
if (packageCount === null) {
    packages = [
        {name: "Bali Adventure", value: "bali", destination: 0, category: 0, price: 499, days: 5, seats: 20, itinerary: ""},
        {name: "Swiss Alps Escape", value: "swiss", destination: 1, category: 1, price: 899, days: 7, seats: 15, itinerary: ""},
        {name: "Thailand Explorer", value: "thailand", destination: 2, category: 2, price: 699, days: 4, seats: 12, itinerary: ""}
    ];
} else {
    for (let i = 0; i < packageCount; i++) {
        let key = "package" + i;
        packages[i] = {
            name: getValue(key + "Name"),
            value: getValue(key + "Value"),
            destination: getNumber(key + "Destination"),
            category: getNumber(key + "Category"),
            price: getNumber(key + "Price"),
            days: getNumber(key + "Days"),
            seats: getNumber(key + "Seats"),
            itinerary: getValue(key + "Itinerary")
        };
    }
}

let bookings = [];
let bookingCount = getNumber("bookingCount");
for (let i = 0; i < bookingCount; i++) {
    let key = "booking" + i;
    bookings[i] = {
        email: getValue(key + "Email"),
        customer: getValue(key + "Customer"),
        name: getValue(key + "Name"),
        date: getValue(key + "Date"),
        amount: getNumber(key + "Amount")
    };
}

function showDestinations() {
    let list = document.getElementById("destination");
    let selected = list.selectedIndex;
    list.length = 1;
    for (let i = 0; i < destinations.length; i++) {
        list.add(new Option(destinations[i].label, destinations[i].value));
    }
    list.selectedIndex = selected;
}

function addRow(table, values) {
    let row = table.insertRow();
    for (let i = 0; i < values.length; i++) {
        row.insertCell().textContent = values[i];
    }
    return row;
}

function addLink(cell, title, action) {
    let link = document.createElement("a");
    link.textContent = title;
    link.className = "actionlink";
    if (title === "Delete") {
        link.className += " deletelink";
    }
    link.href = "#";
    link.onclick = function () {
        action();
        return false;
    };
    cell.appendChild(link);
}

function duration(days) {
    if (days === 1) {
        return "1 Day";
    }
    return days + " Days";
}

function priceText(price) {
    if (Number.isInteger(price)) {
        return "$" + price;
    }
    return "$" + price.toFixed(2);
}
