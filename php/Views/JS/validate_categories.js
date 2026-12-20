function showCategories() {
    let table = document.getElementById("categoryTable");
    table.innerHTML = "";

    for (let i = 0; i < categories.length; i++) {
        let row = addRow(table, [categories[i]]);

        addLink(row.insertCell(), "Edit", function () {
            document.getElementById("categoryIndex").value = i;
            document.getElementById("category_name").value = categories[i];
            document.getElementById("category_name").focus();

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
            document.getElementById("destinationIndex").value = i;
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

    let isValid = true;

    if (name === "") {
        error.textContent = "Category name is required.";
        isValid = false;
    }
    else if (name.length < 3) {
        error.textContent = "Category name must be at least 3 characters long.";
        isValid = false;
    }
    else if (!/^[a-zA-Z][a-zA-Z -]*$/.test(name)) {
        error.textContent = "Use letters, spaces and hyphens only.";
        isValid = false;
    }

    let index = Number(form.edit_index.value);

    for (let i = 0; i < categories.length; i++) {
        if (i !== index && categories[i].toLowerCase() === name.toLowerCase()) {
            error.textContent = "This category already exists.";
            isValid = false;
        }
    }

    if (index >= categories.length) {
        error.textContent = "Please select the row again.";
        isValid = false;
    }

    return isValid;
}

function saveCategory(form) {

    if (!checkCategory(form)) {
        return;
    }

    let name = form.category_name.value.trim();
    let index = Number(form.edit_index.value);
    let message = document.getElementById("categorymessage");

    if (index === -1) {
        categories.push(name);
        message.textContent = "Category saved.";
    }
    else {
        categories[index] = name;
        message.textContent = "Category updated.";
    }

    saveValue("categoryCount", categories.length);

    for (let i = 0; i < categories.length; i++) {
        saveValue("category" + i, categories[i]);
    }

    showCategories();
    form.reset();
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

    let isValid = true;

    if (name === "") {
        error2.textContent = "Destination name is required.";
        isValid = false;
    }
    else if (name.length < 3) {
        error2.textContent = "Destination name must be at least 3 characters long.";
        isValid = false;
    }
    else if (!/^[a-zA-Z][a-zA-Z .'-]*$/.test(name)) {
        error2.textContent = "Please enter a valid destination name.";
        isValid = false;
    }

    if (country === "") {
        error3.textContent = "Country is required.";
        isValid = false;
    }
    else if (country.length < 3) {
        error3.textContent = "Country must be at least 3 characters long.";
        isValid = false;
    }
    else if (!/^[a-zA-Z][a-zA-Z .'-]*$/.test(country)) {
        error3.textContent = "Please enter a valid country name.";
        isValid = false;
    }

    let index = Number(form.edit_index.value);

    for (let i = 0; i < destinations.length; i++) {
        let place = destinations[i];

        if (i !== index &&
            name.toLowerCase() === place.name.toLowerCase() &&
            country.toLowerCase() === place.country.toLowerCase()) {

            error2.textContent = "This destination already exists.";
            isValid = false;
        }
    }

    if (index >= destinations.length) {
        error2.textContent = "Please select the row again.";
        isValid = false;
    }

    return isValid;
}

function saveDestination(form) {

    if (!checkDestination(form)) {
        return;
    }

    let name = form.destination_name.value.trim();
    let country = form.country.value.trim();
    let index = Number(form.edit_index.value);
    let message = document.getElementById("destinationmessage");

    let label = name + ", " + country;

    let place = {
        name: name,
        country: country,
        label: label,
        value: label
    };

    if (index === -1) {
        destinations.push(place);
        message.textContent = "Destination saved.";
    }
    else {
        destinations[index] = place;
        message.textContent = "Destination updated.";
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
}

showCategories();
showDestinationList();

if (document.getElementById("savedCategory")) {

    let field = document.getElementById("category_name");

    field.value = document.getElementById("savedCategory").value;

    document.getElementById("categoryIndex").value =
        document.getElementById("savedIndex").value;

    saveCategory(field.form);

    document.getElementById("categoryIndex").value = -1;
}

if (document.getElementById("savedDestination")) {

    let field = document.getElementById("destination_name");

    field.value = document.getElementById("savedDestination").value;

    document.getElementById("country").value =
        document.getElementById("savedCountry").value;

    document.getElementById("destinationIndex").value =
        document.getElementById("savedIndex").value;

    saveDestination(field.form);

    document.getElementById("destinationIndex").value = -1;
}