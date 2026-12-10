var mobileMenuButton = document.getElementById("mobile-menu-button");
var mobileDrawer = document.getElementById("mobile-drawer");
var mobileDrawerOverlay = document.getElementById("mobile-drawer-overlay");
var mobileDrawerClose = document.getElementById("mobile-drawer-close");
var mobileDrawerTitle = document.getElementById("mobile-drawer-title");
var profileButton = document.getElementById("profile-button");

function setMobileDrawer(isOpen, mode) {
    if (mode) {
        mobileDrawer.setAttribute("data-mode", mode);
        mobileDrawerTitle.textContent = mode == "profile" ? "Profile" : "Explore";
    }

    mobileDrawer.classList.toggle("open", isOpen);
    mobileDrawerOverlay.classList.toggle("open", isOpen);
    mobileMenuButton.setAttribute("aria-expanded", isOpen ? "true" : "false");
    mobileDrawer.setAttribute("aria-hidden", isOpen ? "false" : "true");
    document.body.style.overflow = isOpen ? "hidden" : "";
}

function isMobileViewport() {
    return window.matchMedia("(max-width: 800px)").matches;
}

mobileMenuButton.addEventListener("click", function () {
    setMobileDrawer(true, "browse");
});

mobileDrawerClose.addEventListener("click", function () {
    setMobileDrawer(false);
});

mobileDrawerOverlay.addEventListener("click", function () {
    setMobileDrawer(false);
});

if (profileButton) {
    profileButton.addEventListener("click", function (event) {
        if (isMobileViewport()) {
            event.preventDefault();
            event.stopImmediatePropagation();
            setMobileDrawer(true, "profile");
        }
    });
}

document.addEventListener("keydown", function (event) {
    if (event.key == "Escape") {
        setMobileDrawer(false);
    }
});
