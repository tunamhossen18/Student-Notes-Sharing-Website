function searchNotes() {
    const input = document.getElementById("searchInput");
    const searchValue = input.value.toLowerCase().trim();

    const cards = document.querySelectorAll(".note-card");
    const noResults = document.getElementById("noResults");

    let found = 0;

    cards.forEach(function(card) {
        const content = card.innerText.toLowerCase();

        if (content.includes(searchValue)) {
            card.style.display = "block";
            found++;
        } else {
            card.style.display = "none";
        }
    });

    noResults.hidden = found !== 0;
}

// Search while typing
document.getElementById("searchInput")
.addEventListener("input", searchNotes);