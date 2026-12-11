
function search(form) {
    const destination = form.destination.value;
    const maxBudget = form.max_budget.value;

    const oldError1 = document.getElementById("error1");
    const oldError2 = document.getElementById("error2");

    if (oldError1) {
        oldError1.remove();
    }

    if (oldError2) {
        oldError2.remove();
    }

    const error1 = document.createElement("span");
    const error2 = document.createElement("span");

    error1.id = "error1";
    error2.id = "error2";

    error1.className = "error";
    error2.className = "error";

    let flag = true;

    if (destination === "") {
        error1.textContent = "Destination is required.";
        form.destination.parentNode.appendChild(error1);
        flag = false;
    }

    if (maxBudget === "") {
        error2.textContent = "Max Budget is required.";
        form.max_budget.parentNode.appendChild(error2);
        flag = false;
    }

    if (flag === true) {
        alert("Validation successful!");
    }

    return false;
}
