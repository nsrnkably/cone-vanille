const DEFAULT_STORAGE_KEY = "search-history";

/**
 * Conserve les recherches précédentes d'un champ de recherche et les propose en suggestions.
 * Attribut facultatif : `storage-key` (clé utilisée dans le stockage local).
 */
class SearchHistory extends HTMLElement {
	constructor() {
		super();
	}

	connectedCallback() {
		const input = this.querySelector("input");

		if (!input || !input.form) {
			return;
		}

		this.storageKey = this.getAttribute("storage-key") ?? DEFAULT_STORAGE_KEY;
		this.historyList = this.createHistoryList(input);

		input.setAttribute("list", this.historyList.id);
		input.after(this.historyList);
		this.renderHistory();

		input.form.addEventListener("submit", () => {
			this.saveSearch(input.value);
		});
	}

	/**
	 * Crée la liste native de suggestions associée au champ.
	 * @param {HTMLInputElement} input - Le champ de recherche.
	 * @returns {HTMLDataListElement} La liste de suggestions, vide.
	 */
	createHistoryList(input) {
		const historyList = document.createElement("datalist");

		historyList.id = (input.id || input.name) + "-history";

		return historyList;
	}

	/**
	 * Remplace les suggestions affichées par l'historique enregistré.
	 * @returns {void}
	 */
	renderHistory() {
		this.historyList.replaceChildren();

		for (const search of this.readHistory()) {
			const option = document.createElement("option");
			option.value = search;
			this.historyList.append(option);
		}
	}

	/**
	 * Ajoute une recherche à l'historique conservé et met à jour les suggestions.
	 * @param {string} search - La recherche soumise.
	 * @returns {void}
	 */
	saveSearch(search) {
		const history = this.readHistory();
		const updatedHistory = this.addToHistory(history, search);

		if (updatedHistory !== history) {
			this.writeHistory(updatedHistory);
			this.renderHistory();
		}
	}

	/**
	 * Lit les recherches valides conservées dans le stockage local.
	 * @returns {string[]} Les recherches enregistrées, de la plus récente à la plus ancienne.
	 */
	readHistory() {
		try {
			const storedHistory = JSON.parse(
				window.localStorage.getItem(this.storageKey) ?? "[]",
			);

			if (!Array.isArray(storedHistory)) {
				return [];
			}

			return storedHistory.filter(
				(search) => typeof search === "string" && search.trim() !== "",
			);
		} catch {
			return [];
		}
	}

	/**
	 * Conserve un historique de recherche dans le stockage local.
	 * @param {string[]} history - Les recherches à conserver.
	 * @returns {void}
	 */
	writeHistory(history) {
		try {
			window.localStorage.setItem(this.storageKey, JSON.stringify(history));
		} catch {
			// La recherche doit fonctionner même si le stockage est bloqué.
		}
	}

	/**
	 * Place une recherche non vide au début de l'historique sans créer de doublon.
	 * @param {string[]} history - L'historique actuel.
	 * @param {string} search - La recherche à ajouter.
	 * @returns {string[]} Le nouvel historique, ou l'historique actuel si la recherche est vide.
	 */
	addToHistory(history, search) {
		const normalizedSearch = search.trim();

		if (normalizedSearch === "") {
			return history;
		}

		const comparableSearch = normalizedSearch.toLocaleLowerCase();
		const previousSearches = history.filter(
			(previousSearch) => previousSearch.toLocaleLowerCase() !== comparableSearch,
		);

		return [normalizedSearch, ...previousSearches];
	}
}

customElements.define("search-history", SearchHistory);