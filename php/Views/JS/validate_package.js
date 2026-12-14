let editPackageIndex = -1;
let packageForm = document.getElementById("packageEntryForm");
let packageMessage = document.getElementById("packagemessage");

function savePackages() {
    saveValue("packageCount", packages.length);
    for (let i = 0; i < packages.length; i++) {
        let key = "package" + i;
        let tour = packages[i];
        saveValue(key + "Name", tour.name);
        saveValue(key + "Value", tour.value || tour.name);
        saveValue(key + "Destination", tour.destination);
        saveValue(key + "Category", tour.category);
        saveValue(key + "Price", tour.price);
        saveValue(key + "Days", tour.days);
        saveValue(key + "Seats", tour.seats);
        saveValue(key + "Itinerary", tour.itinerary);
    }
}

function showPackages() {
   let table = document.getElementById("packageTable");
    table.innerHTML = "";
    for (let i = 0; i < packages.length; i++) {
        let tour = packages[i];
        let place = destinations[tour.destination].label;
        let row = addRow(table, [tour.name, place, priceText(tour.price), duration(tour.days), tour.seats]);
        let actions = row.insertCell();
        addLink(actions, "Edit", function () {
            editPackage(i);
        });
        actions.append(" / ");
        addLink(actions, "Delete", function () {
            deletePackage(i);
        });
    }
}

function clearPackageErrors() {
    for (let i = 1; i <= 7; i++) {
        document.getElementById("error" + i).textContent = "";
    }
    packageMessage.textContent = "";
}

function editPackage(index) {
    clearPackageErrors();
    editPackageIndex = index;
    let tour = packages[index];
    packageForm.package.value = tour.name;
    packageForm.destination.selectedIndex = tour.destination + 1;
    packageForm.category.selectedIndex = tour.category + 1;
    packageForm.package_price.value = tour.price;
    packageForm.package_days.value = tour.days;
    packageForm.seats.value = tour.seats;
    packageForm.itinerary.value = tour.itinerary;
    packageForm.package.focus();
}

function deletePackage(index) {
    if (!confirm("Delete " + packages[index].name + "?")) {
        return;
    }
    packages.splice(index, 1);
    if (editPackageIndex === index) {
        editPackageIndex = -1;
        packageForm.reset();
        clearPackageErrors();
    } else if (editPackageIndex > index) {
        editPackageIndex--;
    }
    savePackages();
    showPackages();
    packageMessage.textContent = "Package deleted.";
}

function checkPackage(form) {
    let name = form.package.value.trim();
    let price = Number(form.package_price.value);
    let days = Number(form.package_days.value);
    let seats = Number(form.seats.value);
    let itinerary = form.itinerary.value.trim();
    let isValid = true;
    clearPackageErrors();

    if (name.length < 10) {
        document.getElementById("error1").textContent = "Enter a package name of at least 10 characters.";
        isValid = false;
    } else if (!/^[a-zA-Z0-9 .'-]+$/.test(name)) {
        document.getElementById("error1").textContent = "Please enter a valid package name.";
        isValid = false;
    }
    for (let i = 0; i < packages.length; i++) {
        if (i !== editPackageIndex && packages[i].name.toLowerCase() === name.toLowerCase()) {
            document.getElementById("error1").textContent = "This package name already exists.";
            isValid = false;
        }
    }
    if (form.destination.value === "") {
        document.getElementById("error2").textContent = "Destination is required.";
        isValid = false;
    }
    if (form.category.value === "") {
        document.getElementById("error3").textContent = "Category is required.";
        isValid = false;
    }
    if (price <= 0 || form.package_price.validity.stepMismatch) {
        document.getElementById("error4").textContent = "Enter a positive price with up to two decimal places.";
        isValid = false;
    }
    if (days <= 0 || !Number.isInteger(days)) {
        document.getElementById("error5").textContent = "Enter a positive whole number of days.";
        isValid = false;
    }
    if (seats <= 0 || !Number.isInteger(seats)) {
        document.getElementById("error6").textContent = "Enter a positive whole number of seats.";
        isValid = false;
    }
    if (itinerary.length < 20) {
        document.getElementById("error7").textContent = "Itinerary must be at least 20 characters long.";
        isValid = false;
    }
    if (!isValid) {
        return false;
    }

    let tour = {
        name: name,
        destination: form.destination.selectedIndex - 1,
        category: form.category.selectedIndex - 1,
        price: price,
        days: days,
        seats: seats,
        itinerary: itinerary
    };

    if (editPackageIndex === -1) {
        packages.push(tour);
        packageMessage.textContent = "Package saved.";
    } else {
        tour.value = packages[editPackageIndex].value;
        packages[editPackageIndex] = tour;
        packageMessage.textContent = "Package updated.";
        editPackageIndex = -1;
    }
    savePackages();
    showPackages();
    form.reset();
    return false;
}

function showCategoryOptions() {
    let selected = packageForm.category.selectedIndex;
    packageForm.category.length = 1;
    for (let i = 0; i < categories.length; i++) {
        let value = categories[i].toLowerCase().replace(/[ -]/g, "");
        packageForm.category.add(new Option(categories[i], value));
    }
    packageForm.category.selectedIndex = selected;
}

showDestinations();
showCategoryOptions();
showPackages();
