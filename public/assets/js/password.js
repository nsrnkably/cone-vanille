const DEBOUNCE_DELAY = 250;

/**
 * Valide le mot de passe avec le serveur.
 * @param {string} password
 * @returns {Promise<{valid: boolean, checks: Object<string, {label: string, ok: boolean}>}>}
 */
async function validatePassword(password) {
    const response = await fetch("/api/account/password/validate", {
        method: "POST",
        headers: {
            "Content-Type": "application/json",
            Accept: "application/json",
        },
        body: JSON.stringify({ password }),
    });

    if (!response.ok && response.status !== 422) {
        throw new Error(`Erreur HTTP : ${response.status}`);
    }

    const data = await response.json();

    if (
        typeof data !== "object"
        || data === null
        || typeof data.valid !== "boolean"
        || typeof data.checks !== "object"
        || data.checks === null
    ) {
        throw new TypeError("Réponse de validation invalide.");
    }

    return data;
}

/**
 * Coche ou décoche chaque critère de la liste.
 * @param {HTMLUListElement} criteriaList
 * @param {Object<string, {ok: boolean}>|null} checks
 * @returns {void}
 */
function updateCriteria(criteriaList, checks) {
    for (const item of criteriaList.querySelectorAll("li[data-rule]")) {
        const ok = checks !== null && checks[item.dataset.rule]?.ok === true;
        item.classList.toggle("is-valid", ok);
    }
}

/**
 * Met à jour la liste des critères et le message de rétroaction.
 * @param {HTMLInputElement} passwordInput
 * @param {HTMLUListElement} criteriaList
 * @param {HTMLParagraphElement} feedback
 * @returns {Promise<void>}
 */
async function updatePasswordFeedback(passwordInput, criteriaList, feedback) {
    const password = passwordInput.value;

    // visible dès la première lettre, caché si le champ est vide
    criteriaList.hidden = password === "";

    if (password === "") {
        updateCriteria(criteriaList, null);
        feedback.textContent = "";
        feedback.classList.remove("is-valid");
        return;
    }

    try {
        const data = await validatePassword(password);

        // La personne a continué à taper : on ignore cette ancienne réponse
        if (passwordInput.value !== password) {
            return;
        }

        updateCriteria(criteriaList, data.checks);
        feedback.classList.toggle("is-valid", data.valid);

        const total = Object.keys(data.checks).length;
        const done = Object.values(data.checks).filter((check) => check.ok).length;
        feedback.textContent = data.valid
            ? "Mot de passe valide."
            : `${done} critère(s) sur ${total} rempli(s).`;
    } catch (error) {
        if (passwordInput.value !== password) {
            return;
        }

        console.error(error);
        feedback.classList.remove("is-valid");
        feedback.textContent = "Impossible de vérifier le mot de passe. Veuillez réessayer.";
    }
}

/**
 * Initialise la validation du mot de passe sur la page d'inscription.
 * @returns {void}
 */
function main() {
    const registerPassword = document.querySelector('form[action="/register"] #password');
    const criteriaList = document.querySelector("#password-criteria");

    if (!registerPassword || !criteriaList) {
        return;
    }

    // caché au chargement, seulement si le JavaScript fonctionne
    criteriaList.hidden = true; 

    const feedback = document.createElement("p");
    feedback.className = "auth-form__feedback";
    feedback.setAttribute("role", "status");
    criteriaList.after(feedback);

    let timer;
    registerPassword.addEventListener("input", () => {
        clearTimeout(timer);
        timer = setTimeout(() => {
            updatePasswordFeedback(registerPassword, criteriaList, feedback);
        }, DEBOUNCE_DELAY);
    });
}

main();