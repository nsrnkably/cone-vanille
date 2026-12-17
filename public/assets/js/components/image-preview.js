/**
 * Élément personnalisé qui affiche l'aperçu d'une image.
 * L'aperçu vient du fichier choisi ou, sinon, de l'URL saisie.
 * Masque l'aperçu si les champs sont vides ou si le chargement échoue.
 * Ajoute un bouton pour retirer le fichier choisi.
 */
class ImagePreview extends HTMLElement {
    constructor() {
        super();
        this.objectUrl = null;
    }

    connectedCallback() {
        if (this.clearButton) return;
        const urlInput = this.querySelector('input[name="images[]"]');
        const fileInput = this.querySelector('input[type="file"]');
        const image = this.querySelector("img");

        if (!urlInput || !image) return;


        // Bouton pour annuler le fichier choisi (le champ fichier n'en a pas).
        if (fileInput) {
            this.clearButton = document.createElement("button");
            this.clearButton.type = "button";
            this.clearButton.className = "shop-form__clear-file";
            this.clearButton.textContent = "Retirer le fichier";
            this.clearButton.hidden = true;
            fileInput.after(this.clearButton);
        }

        image.addEventListener("load", () => {
            image.hidden = false;
        });

        image.addEventListener("error", () => {
            image.hidden = true;
        });

        const updatePreview = () => {
            // Libère l'ancien aperçu du fichier, s'il y en avait un.
            this.releaseFile();
            image.hidden = true;

            // Un fichier choisi passe avant l'URL, comme sur le serveur.
            const file = fileInput?.files?.[0];


            // Le bouton apparaît seulement quand un fichier est choisi.
            if (this.clearButton) {
                this.clearButton.hidden = !file;
            }

            if (file) {
                this.objectUrl = URL.createObjectURL(file);
                image.src = this.objectUrl;
                return;
            }

            const url = urlInput.value.trim();

            if (url === "") {
                image.removeAttribute("src");
                return;
            }

            image.src = url;
        };

        this.clearButton?.addEventListener("click", () => {
            fileInput.value = "";
            updatePreview();
            fileInput.focus();
        });

        urlInput.addEventListener("input", updatePreview);
        fileInput?.addEventListener("change", updatePreview);
        fileInput?.addEventListener("input", updatePreview);
        updatePreview();
    }

    disconnectedCallback() {
        this.releaseFile();
    }

    // Libère la mémoire utilisée par l'aperçu d'un fichier.
    releaseFile() {
        if (this.objectUrl) {
            URL.revokeObjectURL(this.objectUrl);
            this.objectUrl = null;
        }
    }
}

customElements.define("image-preview", ImagePreview);