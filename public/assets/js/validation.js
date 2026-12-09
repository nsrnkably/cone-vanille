const DEFAULT_ERROR_CLASS = "form-error";

const MESSAGES = {
	required: "Ce champ est obligatoire.",
	email: "Entrez une adresse courriel valide.",
	url: "Entrez une adresse web valide (qui commence par http:// ou https://).",
	minlength: (min) => "Au moins " + min + " caractères.",
	maxlength: (max) => "Maximum " + max + " caractères.",
	match: "Les deux valeurs ne correspondent pas.",
};

/**
 * Liste les champs du formulaire à valider (ceux qui ont un id).
 * @param {HTMLFormElement} form
 * @returns {HTMLElement[]}
 */
function getFields(form) {
	return [...form.elements].filter(
		(field) => field.id && field.willValidate && !["submit", "button", "reset", "hidden"].includes(field.type),
	);
}

/**
 * Trouve le message d'erreur d'un champ, à partir de ses attributs HTML.
 * @param {HTMLInputElement} field
 * @param {HTMLFormElement} form
 * @returns {string} Le message, ou une chaîne vide si le champ est valide.
 */
function getErrorMessage(field, form) {
	// Les mots de passe ne sont jamais « trimés », comme côté serveur, même quand ils sont affichés (password-toggle change le type en "text").
	const isPassword = field.type === "password" || field.closest("password-toggle") !== null;
	const value = isPassword ? field.value : field.value.trim();

	if (field.required && value === "") {
		return MESSAGES.required;
	}

	if (value === "") {
		return "";
	}

	if (field.type === "email" && field.validity.typeMismatch) {
		return MESSAGES.email;
	}

	if (field.type === "url" && (field.validity.typeMismatch || !/^https?:\/\//i.test(value))) {
		return MESSAGES.url;
	}

	const min = field.getAttribute("minlength");
	if (min && value.length < Number(min)) {
		return MESSAGES.minlength(min);
	}

	const max = field.getAttribute("maxlength");
	if (max && value.length > Number(max)) {
		return MESSAGES.maxlength(max);
	}

	if (field.dataset.match) {
		const other = form.elements.namedItem(field.dataset.match);
		if (other && field.value !== other.value) {
			return MESSAGES.match;
		}
	}

	return "";
}

/**
 * Trouve le paragraphe d'erreur d'un champ (id = "<id du champ>-error"), ou le crée.
 * S'il existe déjà (erreur envoyée par le serveur), il est réutilisé.
 * @param {HTMLElement} field
 * @param {HTMLFormElement} form
 * @returns {HTMLParagraphElement}
 */
function getErrorElement(field, form) {
	const id = field.id + "-error";
	let element = document.getElementById(id);

	if (!element) {
		element = document.createElement("p");
		element.id = id;
		element.className = form.dataset.errorClass ?? DEFAULT_ERROR_CLASS;

		// Si le champ est dans un composant (mot de passe, aperçu d'image), le message va après le composant.
		const anchor = field.closest("password-toggle, image-preview") ?? field;
		anchor.after(element);
	}

	return element;
}

/**
 * Affiche ou retire le message d'erreur d'un champ.
 * @param {HTMLElement} field
 * @param {HTMLFormElement} form
 * @param {string} message
 * @returns {void}
 */
function showError(field, form, message) {
	const element = getErrorElement(field, form);

	element.textContent = message;
	element.hidden = message === "";

	if (message) {
		field.setAttribute("aria-invalid", "true");
	} else {
		field.removeAttribute("aria-invalid");
	}

	// Relie le message au champ pour les lecteurs d'écran, sans effacer les liens existants.
	const ids = (field.getAttribute("aria-describedby") ?? "").split(" ").filter(Boolean);
	if (!ids.includes(element.id)) {
		ids.push(element.id);
		field.setAttribute("aria-describedby", ids.join(" "));
	}
}

/**
 * Valide un champ et affiche son message.
 * @param {HTMLElement} field
 * @param {HTMLFormElement} form
 * @returns {boolean} true si le champ est valide.
 */
function validateField(field, form) {
	const message = getErrorMessage(field, form);
	showError(field, form, message);
	return message === "";
}

/**
 * Active la validation sur un formulaire.
 * @param {HTMLFormElement} form
 * @returns {void}
 */
function initForm(form) {
	// Nos messages remplacent les bulles du navigateur. Sans JS, les bulles et le serveur restent actifs.
	form.noValidate = true;

	form.addEventListener("submit", (event) => {
		const invalidFields = getFields(form).filter((field) => !validateField(field, form));

		if (invalidFields.length > 0) {
			event.preventDefault();
			invalidFields[0].focus();
		}
	});

	// Quand on quitte un champ modifié.
	form.addEventListener("change", (event) => {
		if (getFields(form).includes(event.target)) {
			validateField(event.target, form);
		}
	});

	// Pendant la saisie : on revalide seulement un champ déjà en erreur, pour que le message disparaisse tout de suite.
	form.addEventListener("input", (event) => {
		for (const field of getFields(form)) {
			const isTarget = field === event.target;
			const isLinked = field.dataset.match === event.target.name;

			if ((isTarget || isLinked) && field.getAttribute("aria-invalid") === "true") {
				validateField(field, form);
			}
		}
	});
}

function main() {
	for (const form of document.querySelectorAll("form[data-validate]")) {
		initForm(form);
	}
}

main();