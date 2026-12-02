const DEFAULT_MIN_FIELDS = 1;
const DEFAULT_MAX_FIELDS = Infinity;
const DEFAULT_ADD_LABEL = "Ajouter un champ";
const DEFAULT_REMOVE_LABEL = "Supprimer ce champ";
const DEFAULT_FIELD_SELECTOR = ".repeatable-field";

/**
 * Élément personnalisé qui gère l’ajout et la suppression de groupes de champs.
 * Les attributs `min`, `max`, `add-label`, `remove-label` et `field-selector`
 * permettent de configurer les limites, les boutons et les champs concernés.
 * Le groupe supprimé est vidé avant d’être masqué.
 */
class RepeatableFields extends HTMLElement {
    static observedAttributes = [
        "min",
        "max",
        "add-label",
        "remove-label",
        "field-selector"
    ];

    minFields = DEFAULT_MIN_FIELDS;
    maxFields = DEFAULT_MAX_FIELDS;
    addLabel = DEFAULT_ADD_LABEL;
    removeLabel = DEFAULT_REMOVE_LABEL;
    fieldSelector = DEFAULT_FIELD_SELECTOR;

    connectedCallback() {
        if (this.addButton) return;
        
        this.fieldset = this.querySelector("fieldset");
        if (!this.fieldset) return;

        this.wrappers = this.fieldset.querySelectorAll(this.fieldSelector);
        if (this.wrappers.length === 0) return;

        this.visibleCount = this.countPrefilledFields();

        this.addButton = document.createElement("button");
        this.addButton.type = "button";
        this.addButton.textContent = this.addLabel;

        this.removeButton = document.createElement("button");
        this.removeButton.type = "button";
        this.removeButton.textContent = this.removeLabel;

        this.addButton.addEventListener("click", () => {
            if (this.visibleCount >= this.getMax()) return;

            this.visibleCount++;
            this.updateFields();
        });

        this.removeButton.addEventListener("click", () => {
            if (this.visibleCount <= this.getMin()) return;

            this.clearField(this.wrappers[this.visibleCount - 1]);
            this.visibleCount--;
            this.updateFields();
        });

        this.fieldset.append(this.addButton);
        this.updateFields();
    }
    
    /**
     * Met à jour la configuration lorsque l'un des attributs observés change.
     * @param {string} name - Nom de l'attribut modifié.
     * @param {string | null} oldValue - Ancienne valeur de l'attribut.
     * @param {string | null} newValue - Nouvelle valeur de l'attribut.
     * @returns {void}
     */
    attributeChangedCallback(name, oldValue, newValue) {
        const number = Number(newValue);

        if (name === "min") {
            this.minFields = newValue !== null && Number.isInteger(number) && number >= 1
                ? number : DEFAULT_MIN_FIELDS;
        }

        if (name === "max") {
            this.maxFields = newValue !== null && Number.isInteger(number) && number >= 1
                ? number : DEFAULT_MAX_FIELDS;
        }

        if (name === "add-label") {
            this.addLabel = newValue ?? DEFAULT_ADD_LABEL;
        }

        if (name === "remove-label") {
            this.removeLabel = newValue ?? DEFAULT_REMOVE_LABEL;
        }

        if (name === "field-selector") {
            this.fieldSelector = newValue || DEFAULT_FIELD_SELECTOR;
        }

        if (!this.addButton) return;

        this.addButton.textContent = this.addLabel;
        this.removeButton.textContent = this.removeLabel;

        if (name === "field-selector") {
            this.wrappers = this.fieldset.querySelectorAll(this.fieldSelector);

            if (this.wrappers.length === 0) {
                this.addButton.hidden = true;
                this.removeButton.hidden = true;
                return;
            }

            this.visibleCount = this.countPrefilledFields();
        }

        this.updateFields();
    }

    /**
     * Retourne le maximum de groupes autorisé par la configuration et le HTML.
     * @returns {number} Nombre maximal de groupes affichables.
     */
    getMax() {
        return Math.min(this.maxFields, this.wrappers.length);
    }

    /**
     * Retourne le minimum de groupes adapté au maximum disponible.
     * @returns {number} Nombre minimal de groupes à conserver.
     */
    getMin() {
        return Math.min(this.minFields, this.getMax());
    }

    /**
     * Détermine le nombre de groupes à afficher jusqu'au dernier groupe rempli.
     * @returns {number} Nombre de groupes à afficher initialement.
     */
    countPrefilledFields() {
        for (let i = this.wrappers.length - 1; i >= this.getMin(); i--) {
            const fields = this.wrappers[i].querySelectorAll(
                "input, textarea, select"
            );

            for (const field of fields) {
                if (field.type === "hidden") continue;

                if (field.type === "checkbox" || field.type === "radio") {
                    if (field.checked) return i + 1;
                } else if (field.value.trim() !== "") {
                    return i + 1;
                }
            }
        }

        return this.getMin();
    }

    /**
     * Vide les champs d'un groupe avant de le masquer.
     * @param {HTMLElement} wrapper - Groupe de champs à vider.
     * @returns {void}
     */
    clearField(wrapper) {
        const fields = wrapper.querySelectorAll(
            "input, textarea, select"
        );

        for (const field of fields) {
            if (field.type === "hidden") continue;

            if (field.type === "checkbox" || field.type === "radio") {
                field.checked = false;
            } else {
                field.value = "";
            }

            field.dispatchEvent(new Event("input", {
                bubbles: true
            }));
        }
    }

    /**
     * Met à jour la visibilité des groupes et des boutons selon les limites.
     * @returns {void}
     */
    updateFields() {
        if (this.wrappers.length === 0) {
            this.addButton.hidden = true;
            this.removeButton.hidden = true;
            return;
        }

        const min = this.getMin();
        const max = this.getMax();

        if (this.visibleCount < min) this.visibleCount = min;
        if (this.visibleCount > max) this.visibleCount = max;

        for (let i = 0; i < this.wrappers.length; i++) {
            this.wrappers[i].hidden = i >= this.visibleCount;
        }

        this.addButton.hidden = this.visibleCount >= max;
        this.removeButton.hidden = this.visibleCount <= min;

        this.wrappers[this.visibleCount - 1].append(this.removeButton);
    }
}

customElements.define("repeatable-fields", RepeatableFields);