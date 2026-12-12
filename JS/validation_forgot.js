function validateForgot(form) {
    const mail = form.user_mail.value.trim();

    const error1 = document.getElementById("error1");
    const resetmessage = document.getElementById("resetmessage");
    let isValid = true;
    const regex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

    error1.innerHTML = "";
    resetmessage.innerHTML = "";

    if (mail === "") {
        error1.innerHTML = "Email is required.";
        isValid = false;
    } else if (!regex.test(mail)) {
        error1.innerHTML = "Please enter a valid email address.";
        isValid = false;
    }

    if (isValid) {
        resetmessage.innerHTML = "Email validated for " + mail + ". This demo does not send reset links.";
        form.reset();
    }

    return false;
}
