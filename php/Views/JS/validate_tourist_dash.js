function filterTours() {
    let destination = document.getElementById("destination").selectedIndex - 1;
    let budget = document.getElementById("max_budget").value;
    let table = document.getElementById("popularToursTable");
    table.innerHTML = "";

    for (let i = 0; i < packages.length; i++) {
        let tour = packages[i];
        if (destination !== -1 && tour.destination !== destination) {
            continue;
        }
        if (budget !== "" && tour.price >= Number(budget)) {
            continue;
        }
        addRow(table, [tour.name, destinations[tour.destination].label, priceText(tour.price), duration(tour.days)]);
    }

    if (table.rows.length === 0) {
        let cell = table.insertRow().insertCell();
        cell.colSpan = 4;
        cell.innerHTML = "No tours found for this selection.";
    }
}

function searchTours(form) {
    let error1 = document.getElementById("error1");
    let error2 = document.getElementById("error2");
    error1.innerHTML = "";
    error2.innerHTML = "";

    if (form.destination.value === "") {
        error1.innerHTML = "Destination is required.";
    }
    if (form.max_budget.value === "") {
        error2.innerHTML = "Max Budget is required.";
    }
    filterTours();
    return false;
}

showDestinations();
filterTours();
