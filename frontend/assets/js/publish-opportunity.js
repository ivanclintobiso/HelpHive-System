var imageInput = document.getElementById("image-input");
var uploadTitle = document.getElementById("upload-title");
var uploadBox = document.querySelector(".upload-box");


setupImagePreview(imageInput, uploadBox, uploadTitle, "Upload an Opportunity Image");

var popupOverlay = document.getElementById("popup-overlay");
var continueEditingButton = document.getElementById("continue-editing");
var publishedToast = document.getElementById("published-toast");


function closeDraftPopup() {
    popupOverlay.classList.add("closed");
}


if (continueEditingButton) {
    continueEditingButton.addEventListener("click", closeDraftPopup);

    document.addEventListener("keydown", function (event) {
        if (event.key == "Escape") {
            closeDraftPopup();
        }
    });
}


if (publishedToast) {
    setTimeout(function () {
        window.location.href = publishedToast.dataset.redirect;
    }, 3000);
}