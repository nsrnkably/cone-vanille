/**
 * Élément personnalisé qui affiche l'aperçu d'une image à partir de son URL.
 * Met à jour l'aperçu à chaque saisie.
 * Masque l'aperçu si le champ est vide ou si le chargement échoue.
 */
class ImagePreview extends HTMLElement {
    constructor() {
        super();
    }

    connectedCallback() {
        const input = this.querySelector('input[type="url"]');
        const image = this.querySelector("img");

        if (!input || !image) return;

        image.addEventListener("load", () => {
            image.hidden = false;
        });

        image.addEventListener("error", () => {
            image.hidden = true;
        });

        const updatePreview = () => {
            const url = input.value.trim();

            image.hidden = true;

            if (url === "") {
                image.removeAttribute("src");
                return;
            }

            image.src = url;
        };

        input.addEventListener("input", updatePreview);
        updatePreview();
    }
}

customElements.define("image-preview", ImagePreview);