var registerForm = document.getElementById("register-form");


function showError(fieldName, message) {
    var field = registerForm.elements[fieldName];
    var errorText = document.getElementById(fieldName + "-error");

    if (field.type != "checkbox" && field.type != "radio") {
        field.classList.add("input-error");
    }

    errorText.textContent = message;
}


function clearError(fieldName) {
    var field = registerForm.elements[fieldName];
    var errorText = document.getElementById(fieldName + "-error");

    if (!field || !errorText) {
        return;
    }

    field.classList.remove("input-error");
    errorText.textContent = "";
}


registerForm.addEventListener("submit", function (event) {
    var hasError = false;

    var contactNumber = registerForm.elements["contact_number"].value.trim();
    var reason = registerForm.elements["reason"].value.trim();
    var notes = registerForm.elements["notes"].value.trim();
    var confirmAttend = registerForm.elements["confirm_attend"].checked;
    var agreeRules = registerForm.elements["agree_rules"].checked;

    clearError("contact_number");
    clearError("reason");
    clearError("notes");
    clearError("confirm_attend");
    clearError("agree_rules");

    if (contactNumber == "") {
        showError("contact_number", "Please enter your contact number.");
        hasError = true;
    } else {
        var digitsOnly = contactNumber.replace(/[^0-9]/g, "");

        if (!/^09[0-9]{9}$/.test(digitsOnly)) {
            showError("contact_number", "Please enter a valid Philippine mobile number, for example 0917 123 4567.");
            hasError = true;
        }
    }

    if (reason == "") {
        showError("reason", "Please tell the organizer why you would like to volunteer.");
        hasError = true;
    } else if (reason.length < 10) {
        showError("reason", "Please write at least 10 characters.");
        hasError = true;
    } else if (reason.length > 500) {
        showError("reason", "Please keep this under 500 characters.");
        hasError = true;
    }

    if (notes == "") {
        showError("notes", "Please write a question or message for the organizer.");
        hasError = true;
    } else if (notes.length > 500) {
        showError("notes", "Please keep this under 500 characters.");
        hasError = true;
    }

    if (!confirmAttend) {
        showError("confirm_attend", "Please confirm that you can attend the activity.");
        hasError = true;
    }

    if (!agreeRules) {
        showError("agree_rules", "Please agree to follow the organizer's instructions.");
        hasError = true;
    }

    if (hasError) {
        event.preventDefault();
    }
});


registerForm.addEventListener("input", function (event) {
    clearError(event.target.name);
});


registerForm.addEventListener("change", function (event) {
    clearError(event.target.name);
});
