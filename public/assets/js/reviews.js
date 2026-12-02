/**
 * Initialise l'ajout d'un avis dans la page de détails.
 * @returns {void}
 */
function main() {
    const link = document.querySelector('a[href$="/reviews/create"]');

    if (!link) {
        return;
    }

    link.addEventListener("click", function (event) {
        event.preventDefault();

        const action = new URL("../reviews", link.href);
        const form = createReviewForm(action.href);

        form.addEventListener("submit", function (event) {
            event.preventDefault();
            submitReview(form);
        });

        link.replaceWith(form);
    });
}

main();

/**
 * Crée le champ de sélection de la note.
 * @returns {HTMLDivElement} Le conteneur du champ.
 */
function createRatingField() {
    const container = document.createElement("div");
    
    const label = document.createElement("label");
    label.htmlFor = "review-rating";
    label.textContent = "Note";

    const select = createRatingSelect();

    container.append(label, select);

    return container;
}

/**
 * Crée la liste de sélection de la note.
 * @returns {HTMLSelectElement} La liste de sélection.
 */
function createRatingSelect() {
    const select = document.createElement("select");
    select.id = "review-rating";
    select.name = "rating";
    select.required = true;

    const placeholder = document.createElement("option");
    placeholder.value = "";
    placeholder.textContent = "Choisir une note";

    select.append(placeholder);

    const maximumRating = 5;

    for (let rating = 1; rating <= maximumRating; rating++) {
        const option = document.createElement("option");
        option.value = rating;
        option.textContent = rating + "/" + maximumRating;
        select.append(option);
    }

    return select;
}

/**
 * Crée le champ du commentaire.
 * @returns {HTMLDivElement} Le conteneur du champ.
 */
function createTextField() {
    const container = document.createElement("div");

    const label = document.createElement("label");
    label.htmlFor = "review-text";
    label.textContent = "Avis";

    const textarea = document.createElement("textarea");
    textarea.id = "review-text";
    textarea.name = "text";
    textarea.rows = 8;
    textarea.required = true;

    container.append(label, textarea);

    return container;
}

/**
 * Construit le formulaire d'ajout d'un avis.
 * @param {string} action Adresse de destination du formulaire.
 * @returns {HTMLFormElement} Le formulaire créé.
 */
function createReviewForm(action) {
    const form = document.createElement("form");
    form.method = "post";
    form.action = action;

    const button = document.createElement("button");
    button.type = "submit";
    button.textContent = "Publier l'avis";

    const message = document.createElement("p");
    message.setAttribute("role", "status");

    form.append(createRatingField(), createTextField(), button, message);

    return form;
}

/**
 * Envoie les champs de l'avis au serveur.
 * @param {HTMLFormElement} form Formulaire à envoyer.
 * @throws {Error} Si la requête échoue.
 * @returns {Promise<Response>} La réponse du serveur.
 */
async function sendReviewRequest(form) {
    const rating = form.elements.namedItem("rating").value;
    const text = form.elements.namedItem("text").value;

    const body = new URLSearchParams();
    body.append("rating", rating);
    body.append("text", text);

    let response;

    try {
        response = await fetch(form.action, {
            method: "POST",
            headers: {
                "Content-Type": "application/x-www-form-urlencoded",
            },
            body: body.toString(),
        });
    } catch {
        throw new Error("L'avis n'a pas été enregistré.");
    }
    
    // Évite de confirmer un avis si le serveur renvoie une erreur ou redirige vers une autre page, comme la connexion.
    if (!response.ok) {
        throw new Error("L'avis n'a pas été enregistré.");
    }

    const detailsAddress = new URL(window.location.href);
    const responseAddress = new URL(response.url);

    if (!response.redirected
        || responseAddress.origin !== detailsAddress.origin
        || responseAddress.pathname !== detailsAddress.pathname) {
        throw new Error("Publication non confirmée. Vérifiez votre connexion.");
    }

    return response;
}

/**
 * Gère la soumission du formulaire.
 * @param {HTMLFormElement} form Formulaire de l'avis.
 * @returns {Promise<void>}
 */
async function submitReview(form) {
    const button = form.querySelector('button[type="submit"]');
    const message = form.querySelector('[role="status"]');

    if (button.disabled) {
        return;
    }

    button.disabled = true;
    message.textContent = "";

    try {
        await sendReviewRequest(form);

        message.textContent = "Votre avis a été publié.";
        form.replaceWith(message);
    } catch (error) {
        message.textContent = error.message;
        button.disabled = false;
    }
}
