/**
 * Élément personnalisé qui permet d'ajouter ou de retirer
 * une crèmerie des favoris sans recharger la page.
 * Les textes sont configurables avec des attributs HTML facultatifs.
 */
class FavoriteToggle extends HTMLElement {
    /**
     * Prépare le formulaire et associe l'événement de soumission.
     * @returns {void}
     */

    connectedCallback() {
        if (this.form) return;

        const form = this.querySelector('form[action*="/favorites"]');
        if (!form) return;

        const button = form.querySelector('button[type="submit"]');
        if (!button) return;

        this.form = form;
        this.button = button;

        this.readConfiguration();
        this.message = this.createMessage();

        const wasFavorite =
            new URL(this.form.action).pathname.endsWith("/delete");

        this.button.textContent = wasFavorite
            ? this.removeLabel
            : this.addLabel;

        this.form.addEventListener("submit", (event) => {
            event.preventDefault();
            this.updateFavorite();
        });
    }

    /**
     * Lit les textes configurés avec les attributs HTML.
     * @returns {void}
     */
    readConfiguration() {
        this.addLabel =
            this.getAttribute("add-label") ?? "Ajouter aux favoris";

        this.removeLabel =
            this.getAttribute("remove-label") ?? "Retirer des favoris";

        this.addedMessage =
            this.getAttribute("added-message") ??
            "Crèmerie ajoutée aux favoris.";

        this.removedMessage =
            this.getAttribute("removed-message") ??
            "Crèmerie retirée des favoris.";
    }

    /**
     * Récupère le message de statut ou le crée dans le formulaire.
     * @returns {HTMLElement} L'élément utilisé pour afficher les messages.
     */
    createMessage() {
        let message = this.form.querySelector('[role="status"]');

        if (!message) {
            message = document.createElement("p");
            message.setAttribute("role", "status");
            this.form.append(message);
        }

        return message;
    }

    /**
     * Envoie la requête du formulaire des favoris.
     * @throws {Error} Si la réponse HTTP indique un échec.
     * @returns {Promise<void>}
     */
    async sendFavoriteRequest() {
        // Indique au serveur que la demande vient du JavaScript (même convention que les avis).
        const body = new FormData();
        body.append("format", "json");

        const response = await fetch(this.form.action, {
            method: "POST",
            body,
        });

        if (!response.ok) {
            throw new Error(`Erreur HTTP : ${response.status}`);
        }
    }

    /**
     * Change l'action du formulaire et le texte du bouton.
     * @param {boolean} wasFavorite - L'état du favori avant la requête.
     * @returns {string} Le message de confirmation.
     */
    updateFavoriteForm(wasFavorite) {
        const action = new URL(this.form.action);

        if (wasFavorite) {
            this.form.action = new URL("../favorites", action).href;
            this.button.textContent = this.addLabel;

            return this.removedMessage;
        }

        this.form.action = new URL("favorites/delete", action).href;
        this.button.textContent = this.removeLabel;

        return this.addedMessage;
    }

    /**
     * Coordonne la modification du favori et gère les erreurs.
     * @returns {Promise<void>}
     */
    async updateFavorite() {
        if (this.button.disabled) return;

        const wasFavorite =
            new URL(this.form.action).pathname.endsWith("/delete");

        this.button.disabled = true;
        this.message.textContent = "";

        try {
            await this.sendFavoriteRequest();

            this.message.textContent = this.updateFavoriteForm(wasFavorite);
            // Prévient la page que le favori a changé (utilisé par la page « Mes favoris »).
            this.dispatchEvent(new CustomEvent("favorite-change", {
                bubbles: true,
                detail: { favorite: !wasFavorite },
            }));
        } catch (error) {
            console.error(error);

            this.message.textContent =
                "Impossible de modifier les favoris. Veuillez réessayer.";
        } finally {
            this.button.disabled = false;
        }
    }
}

customElements.define("favorite-toggle", FavoriteToggle);