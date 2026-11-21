var opportunityCards = document.querySelectorAll(".opportunity-card");

opportunityCards.forEach(function (card) {
    card.addEventListener("click", function (event) {
        if (event.target.closest(".bookmark-button") || event.target.closest(".saved-button")) {
            return;
        }

        window.location.href = card.dataset.url;
    });
});
