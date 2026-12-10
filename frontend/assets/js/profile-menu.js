var profileMenu = document.getElementById("profile-menu");
var profileButton = document.getElementById("profile-button");

profileButton.addEventListener("click", function () {
    if (window.matchMedia("(max-width: 800px)").matches) {
        return;
    }

    profileMenu.classList.toggle("open");
});

document.addEventListener("click", function (event) {
    if (!profileMenu.contains(event.target)) {
        profileMenu.classList.remove("open");
    }
});

document.addEventListener("keydown", function (event) {
    if (event.key == "Escape") {
        profileMenu.classList.remove("open");
    }
});