function validateLogin(form) {
    const mail = form.user_mail.value;
    const password = form.user_password.value;

    // Remove old error
    const oldErrors = form.querySelectorAll(".error");
    for (let i = 0; i < oldErrors.length; i++) {
        oldErrors[i].remove();
    }

    const error1 = document.createElement("span");
    const error2 = document.createElement("span");

    error1.className = "error";
    error2.className = "error";

    let isValid = true;

    const regex = /^[a-zA-Z0-9.!#$%&'*+/=?^_`{|}~-]+@[a-zA-Z0-9](?:[a-zA-Z0-9-]{0,61}[a-zA-Z0-9])?(?:\.[a-zA-Z0-9](?:[a-zA-Z0-9-]{0,61}[a-zA-Z0-9])?)*$/;

    if (mail === "") {
        error1.textContent = "Email is required.";
        isValid = false;
    } else if (!regex.test(mail)) {
        error1.textContent = "Please enter a valid email address.";
        isValid = false;
    }

    if (password === "") {
        error2.textContent = "Password is required.";
        isValid = false;
    } else if (password.length < 8) {
        error2.textContent = "Password must be at least 8 characters long.";
        isValid = false;
    } else if (password != password.trim()) {
        error2.textContent = "Password cannot have spaces.";
        isValid = false;
    } else if (!/^[\x20-\x7E\u00A0-\uFFFF]+$/.test(password)) {
        error2.textContent = "Password contains invalid characters.";
        isValid = false;
    }

    // Insert Span
    if (error1.textContent) {
        form.user_mail.insertAdjacentElement("beforebegin", error1);
    }
    if (error2.textContent) {
        form.user_password.insertAdjacentElement("beforebegin", error2);
    }

    // Next page, Dashboard
    if (isValid) {
       if (mail === "admin@email.com") {
            window.location.href = "admin_page.html";
        } else if (mail === "manager@email.com") {
            window.location.href = "manager_dashboard.html";
        } else if (mail === "guide@email.com") {
            window.location.href = "tourguide_dashboard.html";
        } else {
            window.location.href = "tourrist_dashboard.html";
        }
    }

    return false;
}