function validateReg(form) {
    const fname = form.first_name.value;
    const lname = form.last_name.value;
    const mail = form.user_mail.value;
    const password = form.user_password.value;
    const confirm_password = form.confirm_password.value;
    const role = form.role.value;

    // Remove old error
    const oldErrors = form.querySelectorAll(".error");
    for (let i = 0; i < oldErrors.length; i++) {
        oldErrors[i].remove();
    }

    const error1 = document.createElement("span");
    const error2 = document.createElement("span");
    const error3 = document.createElement("span");
    const error4 = document.createElement("span");
    const error5 = document.createElement("span");
    const error6 = document.createElement("span");

    error1.className = "error";
    error2.className = "error";
    error3.className = "error";
    error4.className = "error";
    error5.className = "error";
    error6.className = "error";

    let isValid = true;
    const regex = /^[a-zA-Z0-9.!#$%&'*+/=?^_`{|}~-]+@[a-zA-Z0-9](?:[a-zA-Z0-9-]{0,61}[a-zA-Z0-9])?(?:\.[a-zA-Z0-9](?:[a-zA-Z0-9-]{0,61}[a-zA-Z0-9])?)*$/;

    // Check First Name
    if (fname === "") {
        error1.textContent = "First name is required.";
        isValid = false;
    } else if (fname.length < 3) {
        error1.textContent = "First name must be at least 3 characters long.";
        isValid = false;
    } else if (!/^[a-zA-Z]+$/.test(fname)) {
        error1.textContent = "First name can only contain letters.";
        isValid = false;
    }

    // Check Last Name
    if (lname === "") {
        error2.textContent = "Last name is required.";
        isValid = false;
    } else if (lname.length < 3) {
        error2.textContent = "Last name must be at least 3 characters long.";
        isValid = false;
    } else if (!/^[a-zA-Z]+$/.test(lname)) {
        error2.textContent = "Last name can only contain letters.";
        isValid = false;
    }

    // Check Mail
    if (mail === "") {
        error3.textContent = "Email is required.";
        isValid = false;
    } else if (!regex.test(mail)) {
        error3.textContent = "Please enter a valid email address.";
        isValid = false;
    }

    // Check Password
    if (password === "") {
        error4.textContent = "Password is required.";
        isValid = false;
    } else if (password.length < 8) {
        error4.textContent = "Password must be at least 8 characters long.";
        isValid = false;
    } else if (password != password.trim()) {
        error4.textContent = "Password cannot have spaces.";
        isValid = false;
    } else if (!/^[\x20-\x7E\u00A0-\uFFFF]+$/.test(password)) {
        error4.textContent = "Password contains invalid characters.";
        isValid = false;
    } else if (password) {
        const uppercaseRegex = /[A-Z]/;
        const lowercaseRegex = /[a-z]/;
        const digitRegex = /\d/;
        const specialCharRegex = /[!@#$%^&*(),.?":{}|<>]/;
        
        if (!uppercaseRegex.test(password)) {
            error4.textContent = "New password must contain at least one uppercase letter.";
            isValid = false;
        }
        if (!lowercaseRegex.test(password)) {
            error4.textContent = "New password must contain at least one lowercase letter.";
            isValid = false;
        }
        if (!digitRegex.test(password)) {
            error4.textContent = "New password must contain at least one digit.";
            isValid = false;
        }
        if (!specialCharRegex.test(password)) {
            error4.textContent = "New password must contain at least one special character.";
            isValid = false;
        }
    }

    // Check Confirm Password
    if (confirm_password === "") {
        error5.textContent = "Confirm password is required.";
        isValid = false;
    } else if (confirm_password != password) {
        error5.textContent = "Passwords do not match.";
        isValid = false;
    }

    // Check Role
    if (role === "") {
        error6.textContent = "Role is required.";
        isValid = false;
    }

    // Insert Span
    if (error1.textContent) {
        form.first_name.insertAdjacentElement("beforebegin", error1);
    }
    if (error2.textContent) {
        form.last_name.insertAdjacentElement("beforebegin", error2);
    }
    if (error3.textContent) {
        form.user_mail.insertAdjacentElement("beforebegin", error3);
    }
    if (error4.textContent) {
        form.user_password.insertAdjacentElement("beforebegin", error4);
    }
    if (error5.textContent) {
        form.confirm_password.insertAdjacentElement("beforebegin", error5);
    }
    if (error6.textContent) {
        form.role.insertAdjacentElement("beforebegin", error6);
    }

    return isValid;

}