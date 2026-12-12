let reviewKey = "reviews_" + userEmail + "_";
let reviewCount = Number(getValue(reviewKey + "count"));

function showReview(name, rating, comment) {
    document.getElementById("reviewlist").hidden = false;
    let table = document.getElementById("reviewTable");
    addRow(table, [name, rating + "/5", comment]);
}

function checkReview(form) {
    let tour = form.completed_package;
    let rating = form.rating.value;
    let comment = form.comment.value.trim();
    let error1 = document.getElementById("error1");
    let error2 = document.getElementById("error2");
    let error3 = document.getElementById("error3");
    let message = document.getElementById("reviewmessage");
    error1.innerHTML = "";
    error2.innerHTML = "";
    error3.innerHTML = "";
    message.innerHTML = "";
    let isValid = true;

    if (tour.value === "") {
        error1.innerHTML = "Please select a completed package.";
        isValid = false;
    }
    if (rating === "" || rating < 1 || rating > 5) {
        error2.innerHTML = "Please select a rating between 1 and 5.";
        isValid = false;
    }
    if (comment === "") {
        error3.innerHTML = "Comment is required.";
        isValid = false;
    }

    if (isValid) {
        let name = tour.options[tour.selectedIndex].text;
        let key = reviewKey + reviewCount;
        saveValue(key + "Name", name);
        saveValue(key + "Rating", rating);
        saveValue(key + "Comment", comment);
        reviewCount++;
        saveValue(reviewKey + "count", reviewCount);
        showReview(name, rating, comment);
        message.innerHTML = "Review submitted.";
        form.reset();
    }
    return false;
}

for (let i = 0; i < reviewCount; i++) {
    let key = reviewKey + i;
    showReview(getValue(key + "Name"), getValue(key + "Rating"), getValue(key + "Comment"));
}
