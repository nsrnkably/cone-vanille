/**
 * Page « Mes favoris » : quand une crèmerie est retirée des favoris,
 * sa carte disparaît et le compteur est mis à jour, sans recharger la page.
 */
function main() {
    const list = document.querySelector(".shops-page ol");

    if (!list) {
        return;
    }

    list.addEventListener("favorite-change", (event) => {
        if (event.detail.favorite) {
            return;
        }

        event.target.closest("li")?.remove();
        updatePage(list);
    });
}

/**
 * Met à jour le compteur, ou affiche le message de liste vide.
 * @param {HTMLOListElement} list - La liste des crèmeries favorites.
 * @returns {void}
 */
function updatePage(list) {
    const counter = list.previousElementSibling;
    const count = list.children.length;

    // Le message de confirmation était dans la carte retirée : on l'affiche au-dessus de la liste.
    showMessage(list, "Crèmerie retirée des favoris.");

    if (count > 0) {
        counter.textContent = count + " crèmerie(s)";
        return;
    }

    const empty = document.createElement("p");
    const link = document.createElement("a");

    empty.textContent = "Vous n'avez pas encore de crèmerie favorite. ";
    link.href = "/";
    link.textContent = "Découvrir les crèmeries";
    empty.append(link);

    counter.remove();
    list.replaceWith(empty);
}

/**
 * Affiche un message de statut au-dessus de la liste.
 * @param {HTMLElement} list - La liste des crèmeries.
 * @param {string} text - Le message à afficher.
 * @returns {void}
 */
function showMessage(list, text) {
    let message = document.querySelector(".favorites-page__status");

    if (!message) {
        message = document.createElement("p");
        message.className = "favorites-page__status";
        message.setAttribute("role", "status");
        list.closest(".shops-page").querySelector(".shops-page__title").after(message);
    }

    message.textContent = text;
}

main();