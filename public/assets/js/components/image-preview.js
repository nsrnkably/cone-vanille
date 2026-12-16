/**
 * Élément personnalisé qui affiche l'aperçu d'une image.
 * L'aperçu vient du fichier choisi ou, sinon, de l'URL saisie.
 * Masque l'aperçu si les champs sont vides ou si le chargement échoue.
 */
class ImagePreview extends HTMLElement {
    constructor() {
        super();
        this.objectUrl = null;
    }

    connectedCallback() {
        const urlInput = this.querySelector('input[name="images[]"]');
        const fileInput = this.querySelector('input[type="file"]');
        const image = this.querySelector("img");

        if (!urlInput || !image) return;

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

        urlInput.addEventListener("input", updatePreview);
        fileInput?.addEventListener("change", updatePreview);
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