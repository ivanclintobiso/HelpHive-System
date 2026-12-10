var eyeButtons = document.querySelectorAll(".auth-eye");
var codeInput = document.getElementById("reset-code");


eyeButtons.forEach(function (button) {
    button.addEventListener("click", function () {
        var input = document.getElementById(button.dataset.target);
        var icon = button.querySelector("img");

        if (input.type == "password") {
            input.type = "text";
            icon.src = button.dataset.eye;
        } else {
            input.type = "password";
            icon.src = button.dataset.eyeClosed;
        }
    });
});


if (codeInput) {
    codeInput.addEventListener("input", function () {
        codeInput.value = codeInput.value.replace(/[^0-9]/g, "");
    });
}


var forgotCard = document.getElementById("forgot-card");

if (forgotCard) {
    forgotCard.addEventListener("input", function (event) {
        var field = event.target.closest(".auth-field");

        if (!field) {
            return;
        }

        var errorText = field.querySelector(".field-error");

        event.target.classList.remove("input-error");

        if (errorText) {
            errorText.textContent = "";
        }
    });
}
