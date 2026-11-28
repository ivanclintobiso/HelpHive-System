var logoInput = document.getElementById("logo-input");
var logoTitle = document.getElementById("logo-title");
var uploadBox = document.querySelector(".edit-upload");
var firstTitle = logoTitle.textContent.trim();


logoInput.addEventListener("change", function () {
    var file = logoInput.files[0];

    if (!file) {
        logoTitle.textContent = firstTitle;
        return;
    }

    if (file.size > 2 * 1024 * 1024) {
        alert("The logo must be 2 MB or smaller.");
        logoInput.value = "";
        logoTitle.textContent = firstTitle;
        return;
    }

    logoTitle.textContent = file.name;
    uploadBox.classList.remove("input-error");
});
