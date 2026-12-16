sessionStorage.removeItem("travelmate_email");

// Registration returns here with the email filled in. Jodi Ami reg kori
let registeredEmail = sessionStorage.getItem("travelmate_registered");
if (registeredEmail) {
    document.getElementById("user_mail").value = registeredEmail;
    sessionStorage.removeItem("travelmate_registered");
}

function validateLogin(form) {
    const mail = form.user_mail.value.trim().toLowerCase();
    const password = form.user_password.value;

    const error1 = document.getElementById("error1");
    const error2 = document.getElementById("error2");

    error1.innerHTML = "";
    error2.innerHTML = "";

    let isValid = true;

    const regex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

    if (mail === "") {
        error1.innerHTML = "Email is required.";
        isValid = false;
    } else if (!regex.test(mail)) {
        error1.innerHTML = "Please enter a valid email address.";
        isValid = false;
    }

    if (password === "") {
        error2.innerHTML = "Password is required.";
        isValid = false;
    } else if (password.length < 8) {
        error2.innerHTML = "Password must be at least 8 characters long.";
        isValid = false;
    } else if (/\s/.test(password)) {
        error2.innerHTML = "Password cannot have spaces.";
        isValid = false;
    } else if (!/^[\x20-\x7E\u00A0-\uFFFF]+$/.test(password)) {
        error2.innerHTML = "Password contains invalid characters.";
        isValid = false;
    }
    
    return isValid;
}
