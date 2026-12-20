let roleName = "Tourist";
let initial = "T";
let profileItem = document.getElementById("profileItem");

function addProfileLink(title, page) {
    let item = document.createElement("li");
    let link = document.createElement("a");

    link.href = page;
    link.textContent = title;

    item.appendChild(link);
    profileItem.before(item);
}

if (role === "admin") {
    roleName = "Admin";
    initial = "A";

    addProfileLink("Dashboard", "../../Controllers/adminIndexController.php");
    addProfileLink("Categories", "../../Controllers/categoriesIndexController.php");
    addProfileLink("Analytics", "../../Controllers/adminIndexController.php#performance");
}

else if (role === "manager") {
    roleName = "Agency Manager";
    initial = "M";

    addProfileLink("Dashboard", "../../Controllers/managerDashIndexController.php");
    addProfileLink("Manage Packages", "../../Controllers/manage_packageIndexController.php");
    addProfileLink("Bookings", "../../Controllers/managerDashIndexController.php#recentbookings");
    addProfileLink("Assign Guide", "../../Controllers/tourguideIndexController.php?from=manager#assignedschedule");
    addProfileLink("Reports", "../../Controllers/managerDashIndexController.php#statstable");
}

else if (role === "guide") {
    roleName = "Tour Guide";
    initial = "G";

    addProfileLink("Dashboard", "../../Controllers/tourguideIndexController.php");
    addProfileLink("My Schedule", "../../Controllers/tourguideIndexController.php#assignedschedule");
    addProfileLink("Upload Status", "../../Controllers/tourguideIndexController.php#managetrip");
    addProfileLink("Guidelines", "../../Controllers/tourguideIndexController.php#guidelines");
}

else {
    addProfileLink("Dashboard", "../../Controllers/touristIndexController.php");
    addProfileLink("Search Tours", "../../Controllers/touristIndexController.php#searchcard");
    addProfileLink("My Bookings", "../../Controllers/tour_bookingIndexController.php");
    addProfileLink("Reviews", "../../Controllers/reviewIndexController.php");
}

document.getElementById("profileLink").href = location.href;

document.getElementById("sidebarname").textContent = roleName;
document.getElementById("headerAvatar").textContent = initial;
document.getElementById("sidebarAvatar").textContent = initial;

//saved information
let email = getValue(profileKey + "_email");
let phone = getValue(profileKey + "_phone");

//Check empty values
if (!profileName) {
    profileName = "";
}

if (!email) {
    email = userEmail;
}

if (!phone) {
    phone = "";
}

//Display profile information
document.getElementById("full_name").value = profileName;
document.getElementById("user_mail").value = email;
document.getElementById("phone").value = phone;

//Welcome message
if (profileName == "") {
    document.getElementById("welcomename").textContent = "Hi, " + roleName;
} else {
    document.getElementById("welcomename").textContent = "Hi, " + profileName;
}


//Update Profile Validation
function updateProfile(form) {

    const full_name = form.full_name.value.trim();
    const mail = form.user_mail.value.trim().toLowerCase();
    const phone = form.phone.value.trim();

    const error1 = document.getElementById("error1");
    const error2 = document.getElementById("error2");
    const error3 = document.getElementById("error3");

    document.getElementById("profilemessage").textContent = "";

    error1.textContent = "";
    error2.textContent = "";
    error3.textContent = "";

    let isValid = true;

    const regex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

    if (full_name === "") {
        error1.textContent = "Full name is required.";
        isValid = false;
    } else if (full_name.length < 3) {
        error1.textContent = "Full name must be at least 3 characters long.";
        isValid = false;
    } else if (!/^[a-zA-Z]+([ -][a-zA-Z]+)*$/.test(full_name)) {
        error1.textContent = "Use letters, spaces and hyphens only.";
        isValid = false;
    }

    if (mail === "") {
        error2.textContent = "Email is required.";
        isValid = false;
    } else if (!regex.test(mail)) {
        error2.textContent = "Please enter a valid email address.";
        isValid = false;
    }

    if (phone !== "" && !/^\d{11}$/.test(phone)) {
        error3.textContent = "Please enter a valid 11-digit phone number.";
        isValid = false;
    }

    // Update Profile
    if (isValid) {

        saveValue(profileKey + "_name", full_name);
        saveValue(profileKey + "_email", mail);
        saveValue(profileKey + "_phone", phone);

        document.getElementById("welcomename").textContent = "Hi, " + full_name;
        document.getElementById("profilemessage").textContent = "Profile updated.";
    }

    return false;
}

function updatePassword(form) {

    const current_password = form.current_password.value;
    const new_password = form.new_password.value;
    const confirm_password = form.confirm_password.value;

    const error4 = document.getElementById("error4");
    const error5 = document.getElementById("error5");
    const error6 = document.getElementById("error6");

    document.getElementById("passwordmessage").textContent = "";

    error4.textContent = "";
    error5.textContent = "";
    error6.textContent = "";

    let isValid = true;

    if (current_password === "") {
        error4.innerHTML = "Current password is required.";
        isValid = false;
    }

    if (new_password === "") {
        error5.innerHTML = "New password is required.";
        isValid = false;
    } else if (new_password.length < 8) {
        error5.innerHTML = "New password must be at least 8 characters long.";
        isValid = false;
    } else if (/\s/.test(new_password)) {
        error5.innerHTML = "New password cannot have spaces.";
        isValid = false;
    } else if (!/^[\x20-\x7E\u00A0-\uFFFF]+$/.test(new_password)) {
        error5.innerHTML = "New password contains invalid characters.";
        isValid = false;
    } else if (new_password === current_password) {
        error5.innerHTML = "New password cannot be the same as the current password.";
        isValid = false;
    } else {

        const uppercaseRegex = /[A-Z]/;
        const lowercaseRegex = /[a-z]/;
        const digitRegex = /[0-9]/;
        const specialCharRegex = /[!@#$%^&*(),.?":{}|<>]/;

        if (!uppercaseRegex.test(new_password)) {
            error5.innerHTML = "New password must contain at least one uppercase letter.";
            isValid = false;
        }

        if (!lowercaseRegex.test(new_password)) {
            error5.innerHTML = "New password must contain at least one lowercase letter.";
            isValid = false;
        }

        if (!digitRegex.test(new_password)) {
            error5.innerHTML = "New password must contain at least one digit.";
            isValid = false;
        }

        if (!specialCharRegex.test(new_password)) {
            error5.innerHTML = "New password must contain at least one special character.";
            isValid = false;
        }
    }

    if (confirm_password === "") {
        error6.innerHTML = "Confirm password is required.";
        isValid = false;
    } else if (confirm_password != new_password) {
        error6.innerHTML = "Passwords do not match.";
        isValid = false;
    }

    if (isValid) {
        document.getElementById("passwordmessage").textContent =
            "Password validated. This demo does not save passwords.";

        form.reset();
    }

    return false;
}