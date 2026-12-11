function updateProfile(form) {
    const full_name = form.full_name.value;
    const mail = form.user_mail.value;
    const phone = form.phone.value;

    const error1 = document.getElementById("error1");
    const error2 = document.getElementById("error2");
    const error3 = document.getElementById("error3");

    error1.innerHTML = "";
    error2.innerHTML = "";
    error3.innerHTML = "";

    let isValid = true;
    const regex = /^[a-zA-Z0-9.!#$%&'*+/=?^_`{|}~-]+@[a-zA-Z0-9](?:[a-zA-Z0-9-]{0,61}[a-zA-Z0-9])?(?:\.[a-zA-Z0-9](?:[a-zA-Z0-9-]{0,61}[a-zA-Z0-9])?)*$/;

    // Check Name
    if (full_name === "") {
        error1.innerHTML = "Full name is required.";
        isValid = false;
    } else if (full_name.length < 3) {
        error1.innerHTML = "Full name must be at least 3 characters long.";
        isValid = false;
    } else if (!/^[a-zA-Z]+$/.test(full_name)) {
        error1.innerHTML = "Full name can only contain letters.";
        isValid = false;
    }

    // Check Mail
    if (mail === "") {
        error2.innerHTML = "Email is required.";
        isValid = false;
    } else if (!regex.test(mail)) {
        error2.innerHTML = "Please enter a valid email address.";
        isValid = false;
    }

    // Check Phone
    if (phone !== "") {
        error3.innerHTML = "Please enter a phone number.";
        isValid = false;
    } else if(!/^\d{11}$/.test(phone)) {
        error3.innerHTML = "Please enter a valid 11-digit phone number.";
        isValid = false;
    }

    return isValid;

}

function updatePassword(form) {
    const current_password = form.current_password.value;
    const new_password = form.new_password.value;
    const confirm_password = form.confirm_password.value;

    const error4 = document.getElementById("error4");
    const error5 = document.getElementById("error5");
    const error6 = document.getElementById("error6");

    error4.innerHTML = "";
    error5.innerHTML = "";
    error6.innerHTML = "";

    let isValid = true;

    // Check Current Password
    if (current_password === "") {
        error4.innerHTML = "Current password is required.";
        isValid = false;
    } 

    // Check New Password
    if (new_password === "") {
        error5.innerHTML = "New password is required.";
        isValid = false;
    } else if (new_password.length < 8) {
        error5.innerHTML = "New password must be at least 8 characters long.";
        isValid = false;
    } else if (new_password != new_password.trim()) {
        error5.innerHTML = "New password cannot have spaces.";
        isValid = false;
    } else if (!/^[\x20-\x7E\u00A0-\uFFFF]+$/.test(new_password)) {
        error5.innerHTML = "New password contains invalid characters.";
        isValid = false;
    } else if (new_password === current_password) {
        error5.innerHTML = "New password cannot be the same as the current password.";
        isValid = false;
    } else if (new_password) {
        const uppercaseRegex = /[A-Z]/;
        const lowercaseRegex = /[a-z]/;
        const digitRegex = /\d/;
        const specialCharRegex = /[!@#$%^&*(),.?":{}|<>]/;

        if (!uppercaseRegex.test(new_password)) {
            error5.innerHTML = "New password must contain at least one uppercase letter.";
            isValid = false;
        }
        if (!lowercaseRegex.test(new_password)) {
            error5.innerHTML = "New password must contain at least one lowercase letter.";
            isValid = false;
        }
        if (!digitRegex.test(new_password)) {
            error5.innerHTML = "New password must contain at least one digit.";
            isValid = false;
        }
        if (!specialCharRegex.test(new_password)) {
            error5.innerHTML = "New password must contain at least one special character.";
            isValid = false;
        }
    }

    // Check Confirm Password
    if (confirm_password === "") {
        error6.innerHTML = "Confirm password is required.";
        isValid = false;
    } else if (confirm_password != new_password) {
        error6.innerHTML = "Passwords do not match.";
        isValid = false;
    }

    return isValid;
}