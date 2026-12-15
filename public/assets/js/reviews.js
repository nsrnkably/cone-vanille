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
        const message = document.createElement("p");
        message.setAttribute("role", "status");
        message.setAttribute("class", "shop-reviews__message");

        const form = createReviewForm(action.href, message);

        form.addEventListener("submit", function (event) {
            event.preventDefault();
            submitReview(form, message);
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
    textarea.maxLength = 400;

    container.append(label, textarea);

    return container;
}

/**
 * Construit le formulaire d'ajout d'un avis.
 * @param {string} action Adresse de destination du formulaire.
 * @param {HTMLElement} message Message de publication.
 * @returns {HTMLFormElement} Le formulaire créé.
 */
function createReviewForm(action, message) {
    const form = document.createElement("form");
    form.method = "post";
    form.action = action;

    const button = document.createElement("button");
    button.type = "submit";
    button.textContent = "Publier l'avis";

    const actions = document.createElement("div");
    actions.setAttribute("class", "shop-reviews__actions");

    actions.append(button, message);

    form.append(createRatingField(), createTextField(), actions);

    return form;
}

/**
 * Envoie les champs de l'avis au serveur.
 * @param {HTMLFormElement} form Formulaire à envoyer.
 * @returns {Promise<Object>} Les données retournées par le serveur.
 */
async function sendReviewRequest(form) {
    const rating = form.elements.namedItem("rating").value;
    const text = form.elements.namedItem("text").value;

    const body = new URLSearchParams();
    body.append("rating", rating);
    body.append("text", text);
    body.append("format", "json");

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
        throw new Error("Impossible de joindre le serveur.");
    }

    // Vérifie que la requête n'a pas été redirigée.
    if (response.redirected) {
        throw new Error("Publication non confirmée. Vérifiez votre connexion.");
    }

    let data;

    try {
        data = await response.json();
    } catch {
        throw new Error("La réponse du serveur est invalide.");
    }

    // Récupère les messages d'erreur retournés par PHP.
    if (!response.ok) {
        const errors = data.errors ?? {};

        throw new Error(
            errors.general ||
            errors.rating ||
            errors.text ||
            "Impossible de publier l'avis."
        );
    }

    return data;
}

/**
 * Crée un élément de la liste des avis.
 * @param {Object} review Les données de l'avis.
 * @returns {HTMLLIElement} L'élément créé.
 */
function createReviewItem(review) {
    const item = document.createElement("li");
    item.setAttribute("class", "shop-reviews__item");

    const header = document.createElement("header");
    header.setAttribute("class", "shop-reviews__header");

    const author = document.createElement("p");
    author.setAttribute("class", "shop-reviews__author");
    author.textContent = review.first_name + " " + review.last_name;

    const rating = document.createElement("p");
    rating.setAttribute("class", "shop-reviews__rating");
    rating.textContent = review.rating + "/5";

    const date = document.createElement("time");
    date.setAttribute("class", "shop-reviews__date");
    date.setAttribute("datetime", review.date_iso);
    date.textContent = review.date_formatted;

    const text = document.createElement("p");
    text.setAttribute("class", "shop-reviews__text");
    text.textContent = review.comment;

    header.append(author, rating, date);
    item.append(header, text);

    return item;
}

/**
 * Actualise la liste des avis et la note moyenne.
 * @param {Object} data Les données retournées par le serveur.
 * @param {HTMLElement} message Le message de confirmation.
 * @returns {void}
 */
function renderReviews(data, message) {
    const section = document.querySelector(".shop-reviews");
    const title = section.querySelector(".shop-reviews__title");

    const summary = document.createElement("p");
    summary.setAttribute("class", "shop-reviews__summary");
    summary.textContent = "Note moyenne : " + data.average_rating + "/5";

    const list = document.createElement("ul");
    list.setAttribute("class", "shop-reviews__list");

    for (const review of data.reviews) {
        list.append(createReviewItem(review));
    }

    // Actualise la section sans recharger la page.
    section.replaceChildren(title, summary, list, message);
}

/**
 * Gère la soumission du formulaire.
 * @param {HTMLFormElement} form Formulaire de l'avis.
 * @param {HTMLElement} message Message de publication.
 * @returns {Promise<void>}
 */
async function submitReview(form, message) {
    const button = form.querySelector('button[type="submit"]');

    if (button.disabled) {
        return;
    }

    button.disabled = true;
    message.textContent = "";
    message.setAttribute("class", "shop-reviews__message");

    try {
        const data = await sendReviewRequest(form);

        message.textContent = "Votre avis a été publié.";

        renderReviews(data, message);
    } catch (error) {
        message.setAttribute(
            "class",
            "shop-reviews__message shop-reviews__error"
        );

        message.textContent = error.message;
        button.disabled = false;
    }
}
