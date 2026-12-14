let historyTable = document.getElementById("bookingTable");
let packageList = document.getElementById("package");

function showPackageOptions() {
    let selected = packageList.value;
    packageList.length = 1;
    for (let i = 0; i < packages.length; i++) {
        let name = packages[i].name;
        let value = packages[i].value || name;
        packageList.add(new Option(name, value));
        if (value === selected) {
            packageList.selectedIndex = i + 1;
        }
    }
}

showPackageOptions();

for (let i = 0; i < bookings.length; i++) {
    if (bookings[i].email === userEmail) {
        showBooking(historyTable, bookings[i], false);
    }
}

function checkBooking(form) {
    let tour = packages[form.package.selectedIndex - 1];
    let date = form.travel_date.value;
    let count = Number(form.tourist_count.value);
    let today = new Date();
    today.setHours(0, 0, 0, 0);

    let error1 = document.getElementById("error1");
    let error2 = document.getElementById("error2");
    let error3 = document.getElementById("error3");
    let message = document.getElementById("bookingmessage");
    error1.textContent = "";
    error2.textContent = "";
    error3.textContent = "";
    message.textContent = "";
    let isValid = true;

    if (!tour) {
        error1.textContent = "Please select a tour package.";
        isValid = false;
    }
    if (date === "") {
        error2.textContent = "Please select a travel date.";
        isValid = false;
    } else if (new Date(date + "T00:00:00") < today) {
        error2.textContent = "Travel date cannot be in the past.";
        isValid = false;
    }
    if (!Number.isInteger(count) || count < 1) {
        error3.textContent = "Enter a positive whole number of tourists.";
        isValid = false;
    } else if (tour && count > tour.seats) {
        error3.textContent = "Only " + tour.seats + " seats are available.";
        isValid = false;
    }
    if (!isValid) {
        return false;
    }

    let booking = {
        email: userEmail,
        customer: profileName || userEmail || "Tourist",
        name: tour.name,
        date: date,
        amount: Math.round(tour.price * 100) * count / 100
    };
    let key = "booking" + bookings.length;
    saveValue(key + "Email", booking.email);
    saveValue(key + "Customer", booking.customer);
    saveValue(key + "Name", booking.name);
    saveValue(key + "Date", booking.date);
    saveValue(key + "Amount", booking.amount);
    bookings.push(booking);
    saveValue("bookingCount", bookings.length);
    showBooking(historyTable, booking, false);
    let people = count === 1 ? " tourist" : " tourists";
    message.textContent = "Booking requested for " + count + people + ". Total " + priceText(booking.amount);
    form.reset();
    return false;
}
