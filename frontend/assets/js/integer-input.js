document.querySelectorAll('input[name="volunteers_needed"]').forEach(function (input) {
    input.addEventListener("keydown", function (event) {
        if (event.key.length === 1 && !/[0-9]/.test(event.key)) {
            event.preventDefault();
        }
    });

    input.addEventListener("input", function () {
        var cleaned = input.value.replace(/[^0-9]/g, "");

        if (cleaned != input.value) {
            input.value = cleaned;
        }
    });

    input.addEventListener("paste", function (event) {
        event.preventDefault();

        var pastedText = (event.clipboardData || window.clipboardData).getData("text");
        var cleaned = pastedText.replace(/[^0-9]/g, "");

        input.value = (input.value + cleaned).replace(/[^0-9]/g, "");
    });
});
