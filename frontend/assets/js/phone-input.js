function makePhoneText(value) {
    var digits = value.replace(/[^0-9]/g, "");

    if (digits.indexOf("63") == 0) {
        digits = "0" + digits.slice(2);
    }

    digits = digits.slice(0, 11);

    var firstPart = digits.slice(0, 4);
    var secondPart = digits.slice(4, 7);
    var thirdPart = digits.slice(7, 11);
    var text = firstPart;

    if (secondPart != "") {
        text = text + " " + secondPart;
    }

    if (thirdPart != "") {
        text = text + " " + thirdPart;
    }

    return text;
}


var phoneInputs = document.querySelectorAll(".phone-input");

phoneInputs.forEach(function (phoneInput) {
    phoneInput.setAttribute("inputmode", "numeric");
    phoneInput.setAttribute("maxlength", "20");

    if (phoneInput.getAttribute("placeholder") == null) {
        phoneInput.setAttribute("placeholder", "09XX XXX XXXX");
    }

    if (phoneInput.value != "") {
        phoneInput.value = makePhoneText(phoneInput.value);
    }

    phoneInput.addEventListener("input", function () {
        phoneInput.value = makePhoneText(phoneInput.value);
    });
});
