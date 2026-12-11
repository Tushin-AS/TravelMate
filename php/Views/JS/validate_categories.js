function checkCategory(form) {
    const category_name = form.category_name.value.trim();

    const error1 = document.getElementById("error1");
    const categorymessage = document.getElementById("categorymessage");

    // Clear old messages on every submit
    error1.innerHTML = "";
    categorymessage.innerHTML = "";

    let isValid = true;

    // Check Category Name
    if (category_name === "") {
        error1.innerHTML = "Category name is required.";
        isValid = false;
    } else if (category_name.length < 3) {
        error1.innerHTML = "Category name must be at least 3 characters long.";
        isValid = false;
    } else if (!/^[a-zA-Z\s-]+$/.test(category_name)) {
        error1.innerHTML = "Category name can only contain letters, spaces and hyphens.";
        isValid = false;
    }

    // Sample data only: show a message and stay on the page
    if (isValid) {
        categorymessage.innerHTML = "Category saved (sample data only).";
        form.reset();
    }

    return false;
}

function checkDestination(form) {
    const destination_name = form.destination_name.value.trim();
    const country = form.country.value.trim();

    const error2 = document.getElementById("error2");
    const error3 = document.getElementById("error3");
    const destinationmessage = document.getElementById("destinationmessage");

    // Clear old messages on every submit
    [error2, error3].forEach(e => e.innerHTML = "");
    destinationmessage.innerHTML = "";

    let isValid = true;

    // Check Destination Name
    if (destination_name === "") {
        error2.innerHTML = "Destination name is required.";
        isValid = false;
    } else if (destination_name.length < 3) {
        error2.innerHTML = "Destination name must be at least 3 characters long.";
        isValid = false;
    } else if (!/^[a-zA-Z\s-]+$/.test(destination_name)) {
        error2.innerHTML = "Destination name can only contain letters, spaces and hyphens.";
        isValid = false;
    }

    // Check Country
    if (country === "") {
        error3.innerHTML = "Country is required.";
        isValid = false;
    } else if (country.length < 3) {
        error3.innerHTML = "Country must be at least 3 characters long.";
        isValid = false;
    } else if (!/^[a-zA-Z\s]+$/.test(country)) {
        error3.innerHTML = "Country can only contain letters and spaces.";
        isValid = false;
    }

    // Sample data only: show a message and stay on the page
    if (isValid) {
        destinationmessage.innerHTML = "Destination saved (sample data only).";
        form.reset();
    }

    return false;
}