var savedToast = document.getElementById("saved-toast-overlay");
var savedToastTimer = null;


function hideSavedToast() {
    if (savedToast) {
        savedToast.classList.remove("open");
    }
}


function showSavedToast() {
    if (!savedToast) {
        return;
    }

    savedToast.classList.add("open");

    clearTimeout(savedToastTimer);
    savedToastTimer = setTimeout(hideSavedToast, 2000);
}


if (savedToast) {
    savedToast.addEventListener("click", hideSavedToast);
}


function showBookmark(button, isSaved) {
    if (isSaved) {
        button.classList.add("saved");
    } else {
        button.classList.remove("saved");
    }
}


function removeSavedOpportunity(button) {
    sendBookmarkRequest(button);
}


function sendBookmarkRequest(button) {
    var id = button.getAttribute("data-id");
    var url = button.getAttribute("data-url");

    var formData = new FormData();
    formData.append("opportunity_id", id);

    button.disabled = true;

    var csrfToken = document.querySelector('meta[name="csrf-token"]').content;

    fetch(url, { method: "POST", body: formData, headers: { "X-CSRF-Token": csrfToken } })
        .then(function (response) {
            return response.json();
        })
        .then(function (data) {
            button.disabled = false;

            if (data.status == "login_required") {
                document.querySelector(".open-login").click();
            }

            if (data.status == "saved") {
                showBookmark(button, true);
                showSavedToast();
            }

            if (data.status == "removed") {
                showBookmark(button, false);
            }
        })
        .catch(function () {
            button.disabled = false;
        });
}


document.addEventListener("click", function (event) {
    var button = event.target.closest(".bookmark-button");

    if (!button) {
        return;
    }

    if (button.classList.contains("saved")) {
        openUnsaveBox(button);
        return;
    }

    sendBookmarkRequest(button);
});
