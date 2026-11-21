var backLink = document.getElementById("back-link");

if (backLink) {
    backLink.addEventListener("click", function (event) {
        if (document.referrer != "") {
            event.preventDefault();
            history.back();
        }
    });
}
