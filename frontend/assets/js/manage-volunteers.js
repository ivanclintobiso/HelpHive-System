// Manage Volunteers & Hours: Verify Volunteer Hours modal and
// "Decline this volunteer?" confirmation.

var verifyOverlay = document.getElementById("verify-overlay");
var verifyClose = document.getElementById("verify-close");
var verifyForm = document.getElementById("verify-form");
var verifySubtitle = document.getElementById("verify-subtitle");
var verifyRecordId = document.getElementById("verify-record-id");
var verifyExpected = document.getElementById("verify-expected");
var verifyConfirmed = document.getElementById("verify-confirmed");
var verifyNotes = document.getElementById("verify-notes");
var verifyButtons = document.querySelectorAll(".open-verify-modal");
var expectedHours = "";

var declineOverlay = document.getElementById("decline-overlay");
var declineClose = document.getElementById("decline-close");
var declineCancel = document.getElementById("decline-cancel");
var declineConfirm = document.getElementById("decline-confirm");
var declineText = document.getElementById("decline-text");
var declineTitle = document.getElementById("decline-title");
var declineForms = document.querySelectorAll(".decline-form, .approve-form");
var formToConfirm = null;


function formatHoursText(hours) {
    var number = Number(hours);

    if (number == 1) {
        return "1 hour";
    }

    return number + " hours";
}

function openOverlay(overlay) {
    overlay.classList.remove("closed");
    document.body.style.overflow = "hidden";
}

function closeOverlay(overlay) {
    overlay.classList.add("closed");
    document.body.style.overflow = "";
}


// Present keeps the hours editable; Absent and Excused record 0 hours.
function updateHoursForAttendance() {
    var selected = verifyForm.querySelector("input[name='result']:checked");
    var isPresent = selected && selected.value == "present";

    verifyConfirmed.disabled = !isPresent;
    verifyConfirmed.required = isPresent;

    if (!isPresent) {
        verifyConfirmed.value = "0";
    } else if (verifyConfirmed.value == "0" || verifyConfirmed.value == "") {
        verifyConfirmed.value = expectedHours;
    }
}

function openVerifyModal(button) {
    var name = button.getAttribute("data-name");
    var date = button.getAttribute("data-date");
    var attendance = button.getAttribute("data-attendance") || "present";

    expectedHours = button.getAttribute("data-expected");

    verifySubtitle.textContent = "Volunteer: " + name + (date ? " | " + date : "");
    verifyRecordId.value = button.getAttribute("data-record-id");
    verifyExpected.value = formatHoursText(expectedHours);
    verifyConfirmed.value = button.getAttribute("data-confirmed");
    verifyNotes.value = button.getAttribute("data-notes") || "";

    var radio = verifyForm.querySelector("input[name='result'][value='" + attendance + "']");

    if (!radio) {
        radio = verifyForm.querySelector("input[name='result'][value='present']");
    }

    radio.checked = true;
    updateHoursForAttendance();

    openOverlay(verifyOverlay);
    radio.focus();
}

verifyButtons.forEach(function (button) {
    button.addEventListener("click", function () {
        openVerifyModal(button);
    });
});

verifyForm.querySelectorAll("input[name='result']").forEach(function (radio) {
    radio.addEventListener("change", updateHoursForAttendance);
});

verifyClose.addEventListener("click", function () {
    closeOverlay(verifyOverlay);
});

verifyOverlay.addEventListener("click", function (event) {
    if (event.target == verifyOverlay) {
        closeOverlay(verifyOverlay);
    }
});


declineForms.forEach(function (form) {
    form.addEventListener("submit", function (event) {
        if (form.getAttribute("data-confirmed") == "yes") {
            return;
        }

        event.preventDefault();
        formToConfirm = form;

        var isApprove = form.classList.contains("approve-form");
        var name = form.getAttribute("data-name");

        declineTitle.textContent = isApprove ? "Approve this volunteer?" : "Decline this volunteer?";
        declineConfirm.textContent = isApprove ? "Approve" : "Decline";
        declineConfirm.classList.toggle("confirm-approve", isApprove);

        declineText.textContent = isApprove
            ? name + " will be approved for this opportunity and notified by email."
            : name + " will be removed from this opportunity and notified that their registration was declined. This can't be undone.";

        openOverlay(declineOverlay);
        declineCancel.focus();
    });
});

function closeDecline() {
    formToConfirm = null;
    closeOverlay(declineOverlay);
}

declineConfirm.addEventListener("click", function () {
    if (formToConfirm == null) {
        return;
    }

    declineConfirm.disabled = true;
    formToConfirm.setAttribute("data-confirmed", "yes");
    formToConfirm.submit();
});

declineClose.addEventListener("click", closeDecline);
declineCancel.addEventListener("click", closeDecline);

declineOverlay.addEventListener("click", function (event) {
    if (event.target == declineOverlay) {
        closeDecline();
    }
});


// Brief volunteer profile
var profileOverlay = document.getElementById("profile-overlay");
var profileClose = document.getElementById("profile-close");
var profileButtons = document.querySelectorAll(".open-profile-modal");

function setText(id, value) {
    document.getElementById(id).textContent = value || "Not provided";
}

profileButtons.forEach(function (button) {
    button.addEventListener("click", function () {
        document.getElementById("profile-name").textContent = button.getAttribute("data-name");
        document.getElementById("profile-image").src = button.getAttribute("data-image");
        setText("profile-email", button.getAttribute("data-email"));
        setText("profile-phone", button.getAttribute("data-phone"));
        setText("profile-location", button.getAttribute("data-location"));
        setText("profile-joined", button.getAttribute("data-joined"));
        setText("profile-skills", button.getAttribute("data-skills"));
        setText("profile-causes", button.getAttribute("data-causes"));
        setText("profile-about", button.getAttribute("data-about"));

        openOverlay(profileOverlay);
        profileClose.focus();
    });
});

profileClose.addEventListener("click", function () {
    closeOverlay(profileOverlay);
});

profileOverlay.addEventListener("click", function (event) {
    if (event.target == profileOverlay) {
        closeOverlay(profileOverlay);
    }
});

document.addEventListener("keydown", function (event) {
    if (event.key == "Escape") {
        closeOverlay(verifyOverlay);
        closeOverlay(profileOverlay);
        closeDecline();
    }
});
