function checkPackage(form) {
    const package = form.package.value;
    const destination = form.destination.value;
    const category = form.category.value;
    const package_price = form.package_price.value;
    const package_days = form.package_days.value;
    const package_seats = form.seats.value;
    const itinerary = form.itinerary.value;

    const error1 = document.getElementById("error1");
    const error2 = document.getElementById("error2");
    const error3 = document.getElementById("error3");
    const error4 = document.getElementById("error4");
    const error5 = document.getElementById("error5");
    const error6 = document.getElementById("error6");
    const error7 = document.getElementById("error7");

    error1.innerHTML = "";
    error2.innerHTML = "";
    error3.innerHTML = "";
    error4.innerHTML = "";
    error5.innerHTML = "";
    error6.innerHTML = "";
    error7.innerHTML = "";

    let isValid = true;

    // Check Package Name
    if (package === "") {
        error1.innerHTML = "Package name is required.";
        isValid = false;
    } else if (package.length < 10) {
        error1.innerHTML = "Package name must be at least 10 characters long.";
        isValid = false;
    } else if (!/^[a-zA-Z0-9\s]+$/.test(package)) {
        error1.innerHTML = "Package name can only contain letters, numbers, and spaces.";
        isValid = false;
    }

    // Check Destination
    if (destination === "") {
        error2.innerHTML = "Destination is required.";
        isValid = false;
    }

    // Check Category
    if (category === "") {
        error3.innerHTML = "Category is required.";
        isValid = false;
    }

    // Check Price
    if (package_price === "") {
        error4.innerHTML = "Price is required.";
        isValid = false;
    } else if (isNaN(package_price) || package_price <= 0) {
        error4.innerHTML = "Please enter a valid positive number for price.";
        isValid = false;
    }

    // Check Duration
    if (package_days === "") {
        error5.innerHTML = "Duration is required.";
        isValid = false;
    } else if (isNaN(package_days) || package_days <= 0) {
        error5.innerHTML = "Please enter a valid number of days for duration.";
        isValid = false;
    }

    // Check Available Seats
    if (package_seats === "") {
        error6.innerHTML = "Available seats is required.";
        isValid = false;
    } else if (isNaN(package_seats) || package_seats <= 0) {
        error6.innerHTML = "Please enter a valid positive number for available seats.";
        isValid = false;
    }

    // Check Itinerary
    if (itinerary === "") {
        error7.innerHTML = "Itinerary is required.";
        isValid = false;
    } else if (itinerary.length < 20) {
        error7.innerHTML = "Itinerary must be at least 20 characters long.";
        isValid = false;
    }

    return isValid;
}