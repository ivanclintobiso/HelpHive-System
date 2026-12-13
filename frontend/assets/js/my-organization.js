var manageOverlay = document.getElementById("manage-overlay");
var manageClose = document.getElementById("manage-close");
var manageEdit = document.getElementById("manage-edit");
var manageView = document.getElementById("manage-view");
var manageButtons = document.querySelectorAll(".manage-button");

function closeManageModal() {
    manageOverlay.classList.add("closed");
    document.body.style.overflow = "";
}

manageButtons.forEach(function (button) {
    button.addEventListener("click", function () {
        var isPublished = button.getAttribute("data-status") == "published";

        manageEdit.href = button.getAttribute("data-edit-url");
        manageView.href = isPublished ? button.getAttribute("data-view-url") : "#";

        manageView.classList.toggle("disabled", !isPublished);
        manageView.setAttribute("aria-disabled", isPublished ? "false" : "true");

        manageOverlay.classList.remove("closed");
        document.body.style.overflow = "hidden";
    });
});

manageView.addEventListener("click", function (event) {
    if (manageView.classList.contains("disabled")) {
        event.preventDefault();
    }
});

manageClose.addEventListener("click", closeManageModal);

manageOverlay.addEventListener("click", function (event) {
    if (event.target == manageOverlay) {
        closeManageModal();
    }
});

var toastOverlay = document.getElementById("organization-toast-overlay");
var toastClose = document.getElementById("organization-toast-close");

function closeToast() {
    if (toastOverlay) {
        toastOverlay.classList.add("closed");
    }
}

if (toastOverlay) {
    toastClose.addEventListener("click", closeToast);

    toastOverlay.addEventListener("click", function (event) {
        if (event.target == toastOverlay) {
            closeToast();
        }
    });
}

document.addEventListener("keydown", function (event) {
    if (event.key == "Escape") {
        closeManageModal();
        closeToast();
    }
});
