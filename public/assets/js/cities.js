/**
 * Vérifie la structure de la réponse des villes.
 * @param {unknown} value
 * @returns {boolean}
 */
function isCitiesResponse(value) {
    return (
        typeof value === "object"
        && value !== null
        && "city_ids" in value
        && Array.isArray(value.city_ids)
        && value.city_ids.every((id) => typeof id === "number")
    );
}

/**
 * Récupère les identifiants des villes d'une province.
 * @param {string} provinceId Identifiant de la province.
 * @throws {Error} Si la requête échoue.
 * @returns {Promise<string[]>} Identifiants des villes.
 */
async function getCityIds(provinceId) {
    const response = await fetch("/api/cities", {
        method: "POST",
        headers: {
            "Content-Type": "application/json",
        },
        body: JSON.stringify({ province_id: provinceId }),
    });

    if (!response.ok) {
        throw new Error(`Erreur HTTP : ${response.status}`);
    }

    const data = await response.json();

    if (!isCitiesResponse(data)) {
        throw new TypeError("Données de villes invalides.");
    }

    return data.city_ids.map((id) => String(id));
}

/**
 * Récupère les options du champ des villes.
 * @param {HTMLSelectElement} citySelect Champ des villes.
 * @returns {HTMLOptionElement[]} Les options des villes.
 */
function getCityOptions(citySelect) {
    return Array.from(citySelect.options);
}

/**
 * Affiche les villes correspondant à la province.
 * @param {HTMLSelectElement} citySelect Champ des villes.
 * @param {string[]} cityIds Identifiants des villes à afficher.
 * @param {HTMLOptionElement[]} allCityOptions Toutes les villes.
 * @returns {void}
 */
function displayCities(citySelect, cityIds, allCityOptions) {
    citySelect.replaceChildren();

    for (const option of allCityOptions) {
        if (option.value === "" || cityIds.includes(option.value)) {
            citySelect.append(option);
        }
    }
}

/**
 * Met à jour les villes selon la province sélectionnée.
 * @param {HTMLSelectElement} provinceSelect Champ des provinces.
 * @param {HTMLSelectElement} citySelect Champ des villes.
 * @param {HTMLOptionElement[]} allCityOptions Toutes les villes.
 * @param {HTMLParagraphElement} message Message affiché à l'utilisateur.
 * @returns {Promise<void>}
 */
async function updateCities(provinceSelect, citySelect, allCityOptions, message) {
    const provinceId = provinceSelect.value;
    const selectedCityId = citySelect.value;
    message.textContent = "";

    displayCities(citySelect, [], allCityOptions);

    if (provinceId === "") {
        return;
    }

    try {
        const cityIds = await getCityIds(provinceId);

        if (provinceSelect.value !== provinceId) { 
            return;
        }

        displayCities(citySelect, cityIds, allCityOptions);
        citySelect.value = cityIds.includes(selectedCityId) ? selectedCityId : "";
    } catch (error) {

        if (provinceSelect.value !== provinceId) { 
            return;
        }
        console.error(error);
        message.textContent = "Impossible de charger les villes. Veuillez réessayer.";
        displayCities(citySelect, [], allCityOptions);
    }
}

/**
 * Initialise le filtrage des villes selon la province.
 * @returns {void}
 */
function main() {
    const provinceSelect = document.querySelector("#province");
    const citySelect = document.querySelector("#city");

    if (!provinceSelect || !citySelect) {
        return;
    }

    const allCityOptions = getCityOptions(citySelect);
    const message = document.createElement("p");
    message.setAttribute("role", "status");
    citySelect.after(message);

    provinceSelect.addEventListener("change", () => {
        updateCities(provinceSelect, citySelect, allCityOptions, message);
    });

    updateCities(provinceSelect, citySelect, allCityOptions, message);
}

main();
