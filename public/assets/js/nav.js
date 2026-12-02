const themeStorageKey = "cone-theme";

/** Respecte le choix enregistré avant la préférence du système. */
function applySavedTheme() {
    let theme;
    try {
        theme = localStorage.getItem(themeStorageKey);
    } catch {
        // Le bouton reste utilisable si le navigateur bloque le stockage.
    }

    const sombre = theme === "dark" || (
        theme !== "light" && window.matchMedia("(prefers-color-scheme: dark)").matches
    );
    document.body.classList.toggle("dark", sombre);
}

applySavedTheme();

/**
 * Create a button that switch between light and dark mode.
 * @returns {void}
 */
function createButton() {
    const target = document.querySelector("nav") || document.querySelector("[data-theme-toggle]");
    if (!target) {
        return;
    }
    const button = document.createElement("button");
    button.type = "button";
    button.textContent = document.body.classList.contains("dark") ? "Clair" : "Sombre";
    button.id = "dark-mode";
    target.appendChild(button);

    button.addEventListener("click", () => {
        const sombre = document.body.classList.toggle("dark");
        button.textContent = sombre ? "Clair" : "Sombre";
        try {
            localStorage.setItem(themeStorageKey, sombre ? "dark" : "light");
        } catch {
            // Ne pas interrompre le changement de thème si le stockage échoue.
        }
    });

    // Réapplique le choix lors d'un retour à une page conservée par le navigateur.
    window.addEventListener("pageshow", (event) => {
        if (event.persisted) {
            applySavedTheme();
            button.textContent = document.body.classList.contains("dark") ? "Clair" : "Sombre";
        }
    });
}

createButton();
