var featuredBoxes = document.querySelectorAll(".featured-checkbox");
var featuredCount = document.getElementById("featured-count");

function countChecked() {
    var total = 0;

    featuredBoxes.forEach(function (box) {
        if (box.checked) {
            total = total + 1;
        }
    });

    return total;
}

featuredBoxes.forEach(function (box) {
    box.addEventListener("change", function () {
        if (countChecked() > 4) {
            box.checked = false;
            alert("You can only choose up to 4 opportunities.");
        }

        featuredCount.textContent = countChecked();
    });
});
