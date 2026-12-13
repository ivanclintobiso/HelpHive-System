var passwordRow = document.getElementById("password-row");
var passwordForm = document.getElementById("password-form");
var eyeButtons = document.querySelectorAll(".eye-button");
var successOverlay = document.getElementById("success-overlay");


passwordRow.addEventListener("click", function () {
    passwordRow.classList.toggle("open");
    passwordForm.classList.toggle("open");
});


eyeButtons.forEach(function (button) {
    button.addEventListener("click", function () {
        var input = document.getElementById(button.dataset.target);
        var icon = button.querySelector(".eye-icon");

        // Same eye and eye-closed SVGs as the sign-in pop-up
        if (input.type == "password") {
            input.type = "text";
            icon.src = button.dataset.eye;
        } else {
            input.type = "password";
            icon.src = button.dataset.eyeClosed;
        }
    });
});


if (successOverlay) {
    setTimeout(function () {
        successOverlay.classList.add("hide");
    }, 3000);

    successOverlay.addEventListener("click", function () {
        successOverlay.classList.add("hide");
    });
}