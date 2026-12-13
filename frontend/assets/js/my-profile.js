var profileForm = document.getElementById("profile-form");
var profileInputs = document.querySelectorAll(".field-input");
var editButtons = document.querySelectorAll(".edit-trigger");
var namePencil = document.getElementById("name-pencil");
var fullNameInput = document.getElementById("full-name");
var topNameInput = document.getElementById("top-name");


function startEditing() {
    profileForm.classList.add("editing");

    profileInputs.forEach(function (input) {
        input.readOnly = false;
    });

    topNameInput.readOnly = false;
}


topNameInput.addEventListener("input", function () {
    fullNameInput.value = topNameInput.value;
});


fullNameInput.addEventListener("input", function () {
    topNameInput.value = fullNameInput.value;
});


topNameInput.addEventListener("click", function () {
    if (!profileForm.classList.contains("editing")) {
        startEditing();
        topNameInput.focus();
    }
});


editButtons.forEach(function (button) {
    button.addEventListener("click", function () {
        startEditing();
        fullNameInput.focus();
    });
});


namePencil.addEventListener("click", function () {
    startEditing();
    topNameInput.focus();
});


if (profileForm.classList.contains("editing")) {
    startEditing();
}


// My skills: checklist dropdown (same behaviour as the search page skills filter).
var skillButton = document.getElementById("skill-dropdown-button");
var skillMenu = document.getElementById("skill-menu");
var skillHidden = document.getElementById("skills");
var skillText = document.getElementById("skill-dropdown-text");
var skillBoxes = skillMenu.querySelectorAll("input[type='checkbox']");
var skillFilter = skillButton.parentElement;

function syncSkills() {
    var chosen = [];

    skillBoxes.forEach(function (box) {
        if (box.checked) {
            chosen.push(box.value);
        }
    });

    skillHidden.value = chosen.join(", ");
    skillText.textContent = chosen.length > 0 ? chosen.join(", ") : "Choose your skills";
    skillButton.classList.toggle("has-selection", chosen.length > 0);
}

skillButton.addEventListener("click", function (event) {
    event.stopPropagation();

    if (!profileForm.classList.contains("editing")) {
        startEditing();
    }

    var isOpen = skillFilter.classList.toggle("open");
    skillButton.setAttribute("aria-expanded", isOpen ? "true" : "false");
});

skillMenu.addEventListener("click", function (event) {
    event.stopPropagation();
});

skillBoxes.forEach(function (box) {
    box.addEventListener("change", syncSkills);
});

document.addEventListener("click", function () {
    skillFilter.classList.remove("open");
    skillButton.setAttribute("aria-expanded", "false");
});

syncSkills();
