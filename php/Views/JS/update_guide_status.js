function updateStatus(form) {

    const selectedPackage = form.sel_p.value;
    const status = form.status.value;

    const error1 = document.getElementById("error1");
    const error2 = document.getElementById("error2");

    error1.innerHTML = "";
    error2.innerHTML = "";
    
    let isValid = true;

    if (selectedPackage === "") {

        error1.innerHTML = "Please select a package.";
        isValid = false;
    }

    if (status === "") {
        error2.innerHTML = "Please select a status.";
        isValid = false;
    }

    return isValid;
}
