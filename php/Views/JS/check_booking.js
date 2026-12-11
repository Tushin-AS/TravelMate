function checkBooking(form) {
    const package = form.package.value;
    const travel_date = form.travel_date.value;
    tourist_count = form.tourist_count.value;

    const error1 = document.getElementById("error1");
    const error2 = document.getElementById("error2");
    const error3 = document.getElementById("error3");

    error1.innerHTML = "";
    error2.innerHTML = "";
    error3.innerHTML = "";

    let isValid = true;

    // Check Package
    if (package === "") {
        error1.innerHTML = "Please select a tour package.";
        isValid = false;
    }

    // Check Travel Date
    if (travel_date === "") {
        error2.innerHTML = "Please select a travel date.";
        isValid = false;
    } else if (new Date(travel_date) < new Date()) {
        error2.innerHTML = "Travel date cannot be in the past.";
        isValid = false;
    }

    // Check Tourist Count
    if (tourist_count === "") {
        error3.innerHTML = "Please enter the number of tourists.";
        isValid = false;
    } else if (isNaN(tourist_count) || parseInt(tourist_count) <= 0) {
        error3.innerHTML = "Please enter a valid number of tourists.";
        isValid = false;
    }

    return isValid;
}