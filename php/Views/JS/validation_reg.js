function validateReg(form) {
    const fname = form.first_name.value.trim();
    const lname = form.last_name.value.trim();
    const mail = form.user_mail.value.trim().toLowerCase();
    const password = form.user_password.value;
    const confirm_password = form.confirm_password.value;
    const role = form.role.value;

    const error1 = document.getElementById("error1");
    const error2 = document.getElementById("error2");
    const error3 = document.getElementById("error3");
    const error4 = document.getElementById("error4");
    const error5 = document.getElementById("error5");
    const error6 = document.getElementById("error6");

    error1.innerHTML = "";
    error2.innerHTML = "";
    error3.innerHTML = "";
    error4.innerHTML = "";
    error5.innerHTML = "";
    error6.innerHTML = "";

    let isValid = true;
    const regex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

    // Check First Name
    if (fname === "") {
        error1.innerHTML = "First name is required.";
        isValid = false;
    } else if (fname.length < 3) {
        error1.innerHTML = "First name must be at least 3 characters long.";
        isValid = false;
    } else if (!/^[a-zA-Z]+$/.test(fname)) {
        error1.innerHTML = "First name can only contain letters.";
        isValid = false;
    }

    // Check Last Name
    if (lname === "") {
        error2.innerHTML = "Last name is required.";
        isValid = false;
    } else if (lname.length < 3) {
        error2.innerHTML = "Last name must be at least 3 characters long.";
        isValid = false;
    } else if (!/^[a-zA-Z]+$/.test(lname)) {
        error2.innerHTML = "Last name can only contain letters.";
        isValid = false;
    }

    // Check Mail
    if (mail === "") {
        error3.innerHTML = "Email is required.";
        isValid = false;
    } else if (!regex.test(mail)) {
        error3.innerHTML = "Please enter a valid email address.";
        isValid = false;
    }

    // Check Password
    if (password === "") {
        error4.innerHTML = "Password is required.";
        isValid = false;
    } else if (password.length < 8) {
        error4.innerHTML = "Password must be at least 8 characters long.";
        isValid = false;
    } else if (/\s/.test(password)) {
        error4.innerHTML = "Password cannot have spaces.";
        isValid = false;
    } else if (!/^[\x20-\x7E\u00A0-\uFFFF]+$/.test(password)) {
        error4.innerHTML = "Password contains invalid characters.";
        isValid = false;
    } else if (password) {
        const uppercaseRegex = /[A-Z]/;
        const lowercaseRegex = /[a-z]/;
        const digitRegex = /\d/;
        const specialCharRegex = /[!@#$%^&*(),.?":{}|<>]/;

        if (!uppercaseRegex.test(password)) {
            error4.innerHTML = "Password must contain at least one uppercase letter.";
            isValid = false;
        }
        if (!lowercaseRegex.test(password)) {
            error4.innerHTML = "Password must contain at least one lowercase letter.";
            isValid = false;
        }
        if (!digitRegex.test(password)) {
            error4.innerHTML = "Password must contain at least one digit.";
            isValid = false;
        }
        if (!specialCharRegex.test(password)) {
            error4.innerHTML = "Password must contain at least one special character.";
            isValid = false;
        }
    }

    // Check Confirm Password
    if (confirm_password === "") {
        error5.innerHTML = "Confirm password is required.";
        isValid = false;
    } else if (confirm_password != password) {
        error5.innerHTML = "Passwords do not match.";
        isValid = false;
    }

    // Check Role
    if (role === "") {
        error6.innerHTML = "Role is required.";
        isValid = false;
    }

    if (isValid) {
        sessionStorage.setItem("travelmate_registered", mail);
        window.location.href = "../../Controllers/loginIndexController.php";
    }
    return false;
}
