const DEFAULT_API_PATH = "/api/shops";
const DEFAULT_DETAIL_PATH = "/shops/";
const DEFAULT_RESULTS_ID = "shop-list";
const SORT_FIELD_NAME = "sort";
const PROXIMITY_SORT_VALUE = "proximity";

/**
 * Charge les résultats d'une recherche sans recharger la page.
 * Enveloppe un formulaire de recherche et la zone qui affiche les résultats.
 * Attributs facultatifs :
 * - `api-path` : adresse de l'API qui renvoie les résultats ;
 * - `detail-path` : début de l'adresse de la page d'une crèmerie ;
 * - `results-id` : `id` de la zone où afficher les résultats.
 */
class LiveSearch extends HTMLElement {
	constructor() {
		super();
	}

	connectedCallback() {
		const resultsId = this.getAttribute("results-id") ?? DEFAULT_RESULTS_ID;

		this.form = this.querySelector("form");
		this.results = this.querySelector("#" + resultsId);

		if (!this.form || !this.results) {
			return;
		}

		this.apiPath = this.getAttribute("api-path") ?? DEFAULT_API_PATH;
		this.detailPath = this.getAttribute("detail-path") ?? DEFAULT_DETAIL_PATH;

		this.addProximitySortOption();

		this.form.addEventListener("submit", (event) => {
			this.handleSubmit(event);
		});

		window.addEventListener("popstate", () => {
			this.handlePopState();
		});
	}

	/**
	 * Ajoute les champs du formulaire aux paramètres d'une adresse.
	 * @param {URL} url - L'adresse à compléter.
	 * @returns {void}
	 */
	addFormFieldsToUrl(url) {
		const formData = new FormData(this.form);

		for (const [name, value] of formData) {
			url.searchParams.append(name, value);
		}
	}

	/**
	 * Construit l'adresse de l'API à partir des champs du formulaire.
	 * @returns {URL} L'adresse de l'API, avec les paramètres de recherche.
	 */
	buildApiUrl() {
		const url = new URL(this.apiPath, window.location.origin);

		this.addFormFieldsToUrl(url);

		return url;
	}

	/**
	 * Récupère la liste des crèmeries depuis l'API.
	 * @param {URL} url - L'adresse de l'API, avec les paramètres de recherche.
	 * @returns {Promise<Object[]>} La liste des crèmeries.
	 * @throws {Error} Si le serveur est inaccessible ou répond avec une erreur.
	 */
	async fetchShops(url) {
		let response;

		try {
			response = await fetch(url);
		} catch {
			throw new Error("Impossible de joindre le serveur.");
		}

		if (!response.ok) {
			throw new Error("Impossible de charger les crèmeries.");
		}

		let data;

		try {
			data = await response.json();
		} catch {
			throw new Error("La réponse du serveur est invalide.");
		}

		return data.shops;
	}

	/**
	 * Crée le titre d'une crèmerie, avec un lien vers sa page de détails.
	 * @param {Object} shop - La crèmerie reçue de l'API.
	 * @returns {HTMLHeadingElement} Le titre.
	 */
	createShopTitle(shop) {
		const title = document.createElement("h2");
		const link = document.createElement("a");

		link.href = this.detailPath + shop.id;
		link.textContent = shop.name;
		title.append(link);

		return title;
	}

	/**
	 * Crée l'image d'une crèmerie, avec sa légende, ou rien si elle n'a pas d'image.
	 * @param {Object} shop - La crèmerie reçue de l'API.
	 * @returns {HTMLElement|null} La figure, ou null s'il n'y a pas d'image.
	 */
	createShopImage(shop) {
		if (!shop.image) {
			return null;
		}

		const figure = document.createElement("figure");
		const link = document.createElement("a");
		const image = document.createElement("img");
		const caption = document.createElement("figcaption");

		link.href = this.detailPath + shop.id;
		image.src = shop.image.url;
		image.alt = shop.image.caption;
		image.loading = "lazy";
		caption.textContent = shop.image.caption;

		link.append(image);
		figure.append(link, caption);

		return figure;
	}

	/**
	 * Crée l'adresse d'une crèmerie.
	 * @param {Object} shop - La crèmerie reçue de l'API.
	 * @returns {HTMLElement} L'adresse.
	 */
	createShopAddress(shop) {
		const address = document.createElement("address");
		const cityAndProvince = shop.address.city + ", " + shop.address.province;

		address.append(shop.address.street, document.createElement("br"), cityAndProvince);

		return address;
	}

	/**
	 * Crée la note moyenne d'une crèmerie, ou rien si elle n'a pas encore de note.
	 * @param {Object} shop - La crèmerie reçue de l'API.
	 * @returns {HTMLParagraphElement|null} La note, ou null s'il n'y en a pas.
	 */
	createShopRating(shop) {
		if (!shop.average_rating) {
			return null;
		}

		const rating = document.createElement("p");
		rating.textContent = "Note moyenne : " + shop.average_rating.toFixed(1) + "/5";

		return rating;
	}

	/**
	 * Crée la description d'une crèmerie, ou rien si elle n'en a pas.
	 * @param {Object} shop - La crèmerie reçue de l'API.
	 * @returns {HTMLParagraphElement|null} La description, ou null s'il n'y en a pas.
	 */
	createShopDescription(shop) {
		if (!shop.description) {
			return null;
		}

		const description = document.createElement("p");
		description.textContent = shop.description;

		return description;
	}

	/**
	 * Crée la liste des catégories d'une crèmerie, ou rien si elle n'en a pas.
	 * @param {Object} shop - La crèmerie reçue de l'API.
	 * @returns {HTMLUListElement|null} La liste, ou null s'il n'y a pas de catégorie.
	 */
	createShopCategories(shop) {
		if (shop.categories.length === 0) {
			return null;
		}

		const list = document.createElement("ul");

		for (const category of shop.categories) {
			const item = document.createElement("li");
			item.textContent = category;
			list.append(item);
		}

		return list;
	}

	/**
	 * Crée le bouton des favoris d'une crèmerie, seulement pour un client connecté.
	 * @param {Object} shop - La crèmerie reçue de l'API.
	 * @returns {HTMLElement|null} Le bouton, ou null si l'utilisateur n'est pas un client.
	 */
	createFavoriteButton(shop) {
		if (typeof shop.is_favorite !== "boolean") {
			return null;
		}

		const toggle = document.createElement("favorite-toggle");
		const form = document.createElement("form");
		const button = document.createElement("button");

		form.method = "post";
		form.action = this.detailPath + shop.id + (shop.is_favorite ? "/favorites/delete" : "/favorites");
		button.type = "submit";
		button.textContent = shop.is_favorite ? "Retirer des favoris" : "Ajouter aux favoris";

		form.append(button);
		toggle.append(form);

		return toggle;
	}

	/**
	 * Crée l'élément de liste d'une crèmerie, avec toutes ses informations.
	 * @param {Object} shop - La crèmerie reçue de l'API.
	 * @returns {HTMLLIElement} L'élément de liste.
	 */
	createShopItem(shop) {
		const item = document.createElement("li");
		const article = document.createElement("article");
		const parts = [
			this.createShopImage(shop),
			this.createShopTitle(shop),
			this.createShopAddress(shop),
			this.createShopRating(shop),
			this.createShopDescription(shop),
			this.createShopCategories(shop),
			this.createFavoriteButton(shop),
		];

		for (const part of parts) {
			if (part) {
				article.append(part);
			}
		}

		item.append(article);

		return item;
	}

	/**
	 * Remplace la liste des crèmeries affichée dans la page.
	 * @param {Object[]} shops - Les crèmeries à afficher.
	 * @returns {void}
	 */
	renderShops(shops) {
		if (shops.length === 0) {
			this.showMessage("Aucune crèmerie trouvée.");
			return;
		}

		const count = document.createElement("p");
		const list = document.createElement("ol");

		count.textContent = shops.length + " crèmerie(s)";

		for (const shop of shops) {
			list.append(this.createShopItem(shop));
		}

		this.results.replaceChildren(count, list);
	}

	/**
	 * Remplace le contenu de la zone de résultats par un message.
	 * @param {string} message - Le message à afficher.
	 * @returns {void}
	 */
	showMessage(message) {
		const paragraph = document.createElement("p");

		paragraph.textContent = message;
		this.results.replaceChildren(paragraph);
	}

	/**
	 * Charge les crèmeries correspondant au formulaire, puis les affiche.
	 * Ignore la réponse si le formulaire a changé pendant le chargement.
	 * @returns {Promise<void>}
	 */
	async loadShops() {
		const url = this.buildApiUrl();

		try {
			const shops = await this.fetchShops(url);

			if (this.buildApiUrl().href !== url.href) {
				return;
			}

			this.renderShops(shops);
		} catch (error) {
			if (this.buildApiUrl().href !== url.href) {
				return;
			}

			this.showMessage(error.message);
		}
	}

	/**
	 * Ajoute l'option de tri par proximité au menu déroulant, à la fin de la liste.
	 * Ne fait rien si le formulaire n'a pas de menu de tri.
	 * @returns {void}
	 */
	addProximitySortOption() {
		const sortSelect = this.form.elements.namedItem(SORT_FIELD_NAME);

		if (!sortSelect) {
			return;
		}

		const option = document.createElement("option");
		option.value = PROXIMITY_SORT_VALUE;
		option.textContent = "Proximité";
		sortSelect.append(option);

		const params = new URL(window.location.href).searchParams;
		option.selected = params.get(SORT_FIELD_NAME) === PROXIMITY_SORT_VALUE;
	}

	/**
	 * Donne une valeur à un champ caché du formulaire, en le créant s'il n'existe pas encore.
	 * @param {string} name - Le nom du champ (utilisé dans la requête envoyée au serveur).
	 * @param {number} value - La valeur du champ.
	 * @returns {void}
	 */
	setHiddenField(name, value) {
		let field = this.form.elements.namedItem(name);

		if (!field) {
			field = document.createElement("input");
			field.type = "hidden";
			field.name = name;
			this.form.append(field);
		}

		field.value = value;
	}

	/**
	 * Retire un champ caché du formulaire, s'il existe.
	 * @param {string} name - Le nom du champ à retirer.
	 * @returns {void}
	 */
	removeHiddenField(name) {
		const field = this.form.elements.namedItem(name);

		if (field) {
			field.remove();
		}
	}

	/**
	 * Retire les coordonnées (latitude et longitude) du formulaire.
	 * @returns {void}
	 */
	removeCoordinates() {
		this.removeHiddenField("latitude");
		this.removeHiddenField("longitude");
	}

	/**
	 * Ajoute les coordonnées au formulaire, puis charge les crèmeries.
	 * @param {GeolocationPosition} position - La position obtenue.
	 * @returns {void}
	 */
	handlePositionSuccess(position) {
		const sortSelect = this.form.elements.namedItem(SORT_FIELD_NAME);

		if (!sortSelect || sortSelect.value !== PROXIMITY_SORT_VALUE) {
			return;
		}

		this.setHiddenField("latitude", position.coords.latitude);
		this.setHiddenField("longitude", position.coords.longitude);
		this.search();
	}

	/**
	 * Affiche un message d'erreur lorsque la position n'a pas pu être obtenue.
	 * @returns {void}
	 */
	handlePositionError() {
		const sortSelect = this.form.elements.namedItem(SORT_FIELD_NAME);

		if (!sortSelect || sortSelect.value !== PROXIMITY_SORT_VALUE) {
			return;
		}

		this.removeCoordinates();
		sortSelect.value = "name";

		alert("Impossible d'obtenir votre position. Le tri par nom sera appliqué.");

		this.search();
	}

	/**
	 * Demande la position de l'utilisateur, puis charge les crèmeries avec les coordonnées obtenues.
	 * Affiche un message d'erreur si la position n'est pas disponible.
	 * @returns {void}
	 */
	loadShopsWithUserPosition() {
		if (!navigator.geolocation) {
			this.handlePositionError();
			return;
		}

		navigator.geolocation.getCurrentPosition(
			(position) => {
				this.handlePositionSuccess(position);
			},
			() => {
				this.handlePositionError();
			},
		);
	}

	/**
	 * Remplace l'envoi normal du formulaire : charge les résultats sans recharger la page,
	 * après avoir demandé la position si le tri par proximité est choisi.
	 * @param {SubmitEvent} event - L'événement de soumission du formulaire.
	 * @returns {void}
	 */
	handleSubmit(event) {
		const sortSelect = this.form.elements.namedItem(SORT_FIELD_NAME);

		event.preventDefault();

		if (sortSelect && sortSelect.value === PROXIMITY_SORT_VALUE) {
			this.loadShopsWithUserPosition();
		} else {
			this.removeCoordinates();
			this.search();
		}
	}

	/**
	 * Met à jour l'adresse de la page avec les paramètres du formulaire, sans recharger la page.
	 * @returns {void}
	 */
	updatePageUrl() {
		const url = new URL(window.location.href);

		url.search = "";
		this.addFormFieldsToUrl(url);

		// Ne conserve pas les coordonnées dans l'adresse de la page.
		url.searchParams.delete("latitude");
		url.searchParams.delete("longitude");

		// Le tri par proximité nécessite une nouvelle géolocalisation.
		if (url.searchParams.get(SORT_FIELD_NAME) === PROXIMITY_SORT_VALUE) {
			url.searchParams.delete(SORT_FIELD_NAME);
		}

		if (url.href !== window.location.href) {
			history.pushState(null, "", url);
		}
	}

	/**
	 * Lance une recherche : met à jour l'adresse de la page, puis charge les crèmeries.
	 * @returns {void}
	 */
	search() {
		this.updatePageUrl();
		this.loadShops();
	}

	/**
	 * Remplit le formulaire avec les paramètres de l'adresse actuelle de la page.
	 * @returns {void}
	 */
	fillFormFromUrl() {
		const params = new URL(window.location.href).searchParams;

		for (const field of this.form.elements) {
			if (field.type === "checkbox") {
				field.checked = params.getAll(field.name).includes(field.value);
			} else if (field.type === "search" || field.type === "text") {
				field.value = params.get(field.name) ?? "";
			} else if (field.tagName === "SELECT") {
				field.value = params.get(field.name) ?? field.options[0].value;
			}
		}

		// Ne récupère pas les coordonnées depuis l'adresse de la page.
		this.removeCoordinates();
	}

	/**
	 * Réagit au bouton « retour » ou « avancer » du navigateur : remet le formulaire et la liste comme dans l'adresse.
	 * @returns {void}
	 */
	handlePopState() {
		this.fillFormFromUrl();
		this.loadShops();
	}
}

customElements.define("live-search", LiveSearch);