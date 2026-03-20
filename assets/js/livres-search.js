document.addEventListener("DOMContentLoaded", function() {
    const searchInput = document.getElementById("search-livres");
    const resultsContainer = document.querySelector(".carousel");

    if (!searchInput || !resultsContainer) {
        console.error("Éléments non trouvés dans le DOM");
        return;
    }

    searchInput.addEventListener("keyup", function() {
        fetch(`index.php?page=livres_search&q=${encodeURIComponent(this.value)}`)
            .then(response => response.json())
            .then(data => {
                resultsContainer.innerHTML = "";

                if (data.length === 0) {
                    resultsContainer.innerHTML = "<p>Aucun livre trouvé.</p>";
                    return;
                }

                data.forEach(livre => {
                    resultsContainer.innerHTML += `
                        <a href="${livre.lien}" target="_blank" rel="noopener noreferrer" class="card" style="text-decoration:none; color:inherit;">
                            <img src="${livre.image}" alt="${livre.titre}">
                            <p>${livre.titre}</p>
                        </a>
                    `;
                });
            });
    });
});