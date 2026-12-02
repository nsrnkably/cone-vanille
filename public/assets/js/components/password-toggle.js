const DEFAULT_SHOW_LABEL = "Afficher";
const DEFAULT_HIDE_LABEL = "Masquer";

/**
 * Ajoute un bouton pour afficher ou masquer le mot de passe du champ qu'il contient.
 * Attributs facultatifs : `show-label` et `hide-label` (textes du bouton),
 * `button-class` (classes CSS du bouton).
 */
class PasswordToggle extends HTMLElement {
	constructor() {
		super();
	}

	connectedCallback() {
		const input = this.querySelector("input");

		if (!input) {
			return;
		}

		this.showLabel = this.getAttribute("show-label") ?? DEFAULT_SHOW_LABEL;
		this.hideLabel = this.getAttribute("hide-label") ?? DEFAULT_HIDE_LABEL;

		input.after(this.createButton(input));
	}

	/**
	 * Crée le bouton qui affiche ou masque le mot de passe.
	 * @param {HTMLInputElement} input - Le champ du mot de passe.
	 * @returns {HTMLButtonElement} Le bouton.
	 */
	createButton(input) {
		const button = document.createElement("button");

		button.type = "button";
		button.className = this.getAttribute("button-class") ?? "";
		button.textContent = this.showLabel;
		button.addEventListener("click", () => {
			this.toggle(input, button);
		});

		return button;
	}

	/**
	 * Affiche ou masque le mot de passe, et met à jour le texte du bouton.
	 * @param {HTMLInputElement} input - Le champ du mot de passe.
	 * @param {HTMLButtonElement} button - Le bouton qui contrôle le champ.
	 * @returns {void}
	 */
	toggle(input, button) {
		const isVisible = input.type === "text";

		input.type = isVisible ? "password" : "text";
		button.textContent = isVisible ? this.showLabel : this.hideLabel;
	}
}

customElements.define("password-toggle", PasswordToggle);