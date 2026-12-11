function checkReview(form) {
    const completed_package = form.completed_package.value;
    const rating = form.rating.value;
    const comment = form.comment.value;

    const error1 = document.getElementById("error1");
    const error2 = document.getElementById("error2");
    const error3 = document.getElementById("error3");

    error1.innerHTML = "";
    error2.innerHTML = "";
    error3.innerHTML = "";

    let isValid = true;

    // Check Completed Package
    if (completed_package === "") {
        error1.innerHTML = "Please select a completed package.";
        isValid = false;
    }

    // Check Rating
    if (rating === "") {
        error2.innerHTML = "Rating is required.";
        isValid = false;
    } else if (isNaN(rating) || rating < 1 || rating > 5) {
        error2.innerHTML = "Please enter a valid rating between 1 and 5.";
        isValid = false;
    }

    // Check Comment
    if (comment === "") {
        error3.innerHTML = "Comment is required.";
        isValid = false;
    }

    return isValid;
}