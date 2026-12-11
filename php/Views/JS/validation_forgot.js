function validateForgot(form) {
    const mail = form.user_mail.value.trim();

    const error1 = document.getElementById("error1");
    const resetmessage = document.getElementById("resetmessage");
    let isValid = true;
    const regex = /^[a-zA-Z0-9.!#$%&'*+/=?^_`{|}~-]+@[a-zA-Z0-9](?:[a-zA-Z0-9-]{0,61}[a-zA-Z0-9])?(?:\.[a-zA-Z0-9](?:[a-zA-Z0-9-]{0,61}[a-zA-Z0-9])?)*$/;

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
        resetmessage.innerHTML = "A password reset link has been sent to " + mail + " (sample data only).";
        form.reset();
    }

    return false;
}