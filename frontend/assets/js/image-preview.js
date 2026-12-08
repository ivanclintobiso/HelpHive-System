function setupImagePreview(imageInput, uploadBox, uploadTitle, emptyText) {
    var preview = uploadBox.querySelector(".upload-preview");

    if (preview == null) {
        preview = document.createElement("img");
        preview.className = "upload-preview";
        preview.alt = "Selected image preview";
        uploadBox.appendChild(preview);
    }

    var changeText = document.createElement("span");
    changeText.className = "upload-change-text";
    changeText.textContent = "Click to change image";
    uploadBox.appendChild(changeText);

    var firstImage = preview.getAttribute("src");

    function showFirstState() {
        uploadTitle.textContent = emptyText;

        if (firstImage) {
            preview.src = firstImage;
            uploadBox.classList.add("has-preview");
        } else {
            preview.removeAttribute("src");
            uploadBox.classList.remove("has-preview");
        }
    }

    imageInput.addEventListener("change", function () {
        var file = imageInput.files[0];

        if (!file) {
            showFirstState();
            return;
        }

        if (file.type.indexOf("image/") != 0) {
            alert("Please choose an image file only.");
            imageInput.value = "";
            showFirstState();
            return;
        }

        if (file.size > 2 * 1024 * 1024) {
            alert("The image must be 2 MB or smaller.");
            imageInput.value = "";
            showFirstState();
            return;
        }

        var reader = new FileReader();

        reader.onload = function (event) {
            preview.src = event.target.result;
            uploadBox.classList.add("has-preview");
            uploadBox.classList.remove("input-error");
        };

        reader.readAsDataURL(file);
    });
}
