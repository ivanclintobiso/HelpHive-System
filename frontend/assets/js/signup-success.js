var successOverlay = document.getElementById("signup-success-overlay");
var successTitle = document.getElementById("signup-success-title");
var successText = document.getElementById("signup-success-text");
var successCount = document.getElementById("signup-success-count");
var successNumber = document.getElementById("signup-success-number");

var secondsLeft = 3;

document.body.style.overflow = "hidden";


function showLoginDone() {
    successTitle.textContent = "Login Successful!";
    successText.textContent = "You are now logged in to HelpHive. Start finding opportunities near you.";
    successCount.textContent = "Welcome to the hive!";

    setTimeout(function () {
        successOverlay.classList.remove("open");
        document.body.style.overflow = "";
    }, 1500);
}


var countdown = setInterval(function () {
    secondsLeft = secondsLeft - 1;

    if (secondsLeft > 0) {
        successNumber.textContent = secondsLeft;
    } else {
        clearInterval(countdown);
        showLoginDone();
    }
}, 1000);
