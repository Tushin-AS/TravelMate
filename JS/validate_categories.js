let editCategoryIndex = -1;
let editDestinationIndex = -1;

function showCategories() {
    let table = document.getElementById("categoryTable");
    table.innerHTML = "";
    for (let i = 0; i < categories.length; i++) {
        let row = addRow(table, [categories[i]]);
        addLink(row.insertCell(), "Edit", function () {
            editCategoryIndex = i;
            let field = document.getElementById("category_name");
            field.value = categories[i];
            field.focus();
            document.getElementById("error1").textContent = "";
            document.getElementById("categorymessage").textContent = "";
        });
    }
}

function showDestinationList() {
    let table = document.getElementById("destinationTable");
    table.innerHTML = "";
    for (let i = 0; i < destinations.length; i++) {
        let place = destinations[i];
        let row = addRow(table, [place.name, place.country]);
        addLink(row.insertCell(), "Edit", function () {
            editDestinationIndex = i;
            document.getElementById("destination_name").value = place.name;
            document.getElementById("country").value = place.country;
            document.getElementById("destination_name").focus();
            document.getElementById("error2").textContent = "";
            document.getElementById("error3").textContent = "";
            document.getElementById("destinationmessage").textContent = "";
        });
    }
}

function checkCategory(form) {
    let name = form.category_name.value.trim();
    let error = document.getElementById("error1");
    let message = document.getElementById("categorymessage");
    error.textContent = "";
    message.textContent = "";

    if (name === "") {
        error.textContent = "Category name is required.";
    } else if (name.length < 3) {
        error.textContent = "Category name must be at least 3 characters long.";
    } else if (!/^[a-zA-Z][a-zA-Z -]*$/.test(name)) {
        error.textContent = "Use letters, spaces and hyphens only.";
    }

    for (let i = 0; i < categories.length; i++) {
        if (i !== editCategoryIndex && categories[i].toLowerCase() === name.toLowerCase()) {
            error.textContent = "This category already exists.";
        }
    }
    if (error.textContent !== "") {
        return false;
    }

    if (editCategoryIndex === -1) {
        categories.push(name);
        message.textContent = "Category saved.";
    } else {
        categories[editCategoryIndex] = name;
        message.textContent = "Category updated.";
        editCategoryIndex = -1;
    }
    saveValue("categoryCount", categories.length);
    for (let i = 0; i < categories.length; i++) {
        saveValue("category" + i, categories[i]);
    }
    showCategories();
    form.reset();
    return false;
}

function checkDestination(form) {
    let name = form.destination_name.value.trim();
    let country = form.country.value.trim();
    let error2 = document.getElementById("error2");
    let error3 = document.getElementById("error3");
    let message = document.getElementById("destinationmessage");
    error2.textContent = "";
    error3.textContent = "";
    message.textContent = "";

    if (name === "") {
        error2.textContent = "Destination name is required.";
    } else if (name.length < 3) {
        error2.textContent = "Destination name must be at least 3 characters long.";
    } else if (!/^[a-zA-Z][a-zA-Z .'-]*$/.test(name)) {
        error2.textContent = "Please enter a valid destination name.";
    }

    if (country === "") {
        error3.textContent = "Country is required.";
    } else if (country.length < 3) {
        error3.textContent = "Country must be at least 3 characters long.";
    } else if (!/^[a-zA-Z][a-zA-Z .'-]*$/.test(country)) {
        error3.textContent = "Please enter a valid country name.";
    }

    for (let i = 0; i < destinations.length; i++) {
        let place = destinations[i];
        if (i !== editDestinationIndex && name.toLowerCase() === place.name.toLowerCase()
            && country.toLowerCase() === place.country.toLowerCase()) {
            error2.textContent = "This destination already exists.";
        }
    }
    if (error2.textContent !== "" || error3.textContent !== "") {
        return false;
    }

    let label = name + ", " + country;
    if (editDestinationIndex === -1) {
        destinations.push({name: name, country: country, label: label, value: label});
        message.textContent = "Destination saved.";
    } else {
        destinations[editDestinationIndex] = {name: name, country: country, label: label, value: label};
        message.textContent = "Destination updated.";
        editDestinationIndex = -1;
    }
    saveValue("destinationCount", destinations.length);
    for (let i = 0; i < destinations.length; i++) {
        let key = "destination" + i;
        saveValue(key + "Name", destinations[i].name);
        saveValue(key + "Country", destinations[i].country);
        saveValue(key + "Label", destinations[i].label);
        saveValue(key + "Value", destinations[i].value);
    }
    showDestinationList();
    form.reset();
    return false;
}

showCategories();
showDestinationList();
