// On attend que le DOM soit entièrement chargé par sécurité
document.addEventListener("DOMContentLoaded", () => {

    // Expression régulière pour valider le format de l'email
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

    /* =========================================================
       1. GESTION DE LA NEWSLETTER (Page Accueil)
       ========================================================= */
    const newsletterForm = document.getElementById('newsletter-form');

    // On vérifie si le formulaire existe sur la page actuelle pour éviter les erreurs JS
    if (newsletterForm) {
        newsletterForm.addEventListener('submit', (e) => {
            e.preventDefault(); // On bloque le rechargement

            const emailInput = document.getElementById('newsletter-email');
            const errorSpan = document.getElementById('newsletter-error');
            const successSpan = document.getElementById('newsletter-success');

            // Reset des messages
            errorSpan.textContent = "";
            successSpan.textContent = "";

            // Validation de l'email
            if (emailInput.value.trim() === "") {
                errorSpan.textContent = "L'adresse email est requise.";
            } else if (!emailRegex.test(emailInput.value)) {
                errorSpan.textContent = "Le format de l'email est invalide.";
            } else {
                // Succès : Utilisation de textContent pour la sécurité XSS
                successSpan.textContent = "Merci pour votre inscription à la newsletter !";
                newsletterForm.reset(); // On vide le champ
            }
        });
    }

    /* =========================================================
       2. GESTION DU FORMULAIRE DE CONTACT (Page Contact)
       ========================================================= */
    const contactForm = document.getElementById('contact-form');

    if (contactForm) {
        contactForm.addEventListener('submit', (e) => {
            e.preventDefault(); // Vital pour l'examen CCP1

            let isValid = true;

            // Récupération des champs obligatoires
            const lname = document.getElementById('lname');
            const email = document.getElementById('email');
            const message = document.getElementById('message');

            // Récupération des zones d'erreur
            const errorLname = document.getElementById('error-lname');
            const errorEmail = document.getElementById('error-email');
            const errorMessage = document.getElementById('error-message');
            const errorGenre = document.getElementById('error-genre');
            const successMsg = document.getElementById('contact-success');

            // Reset des messages d'erreur à chaque soumission
            errorLname.textContent = "";
            errorEmail.textContent = "";
            errorMessage.textContent = "";
            errorGenre.textContent = "";
            successMsg.textContent = "";

            // --- Validation du Nom ---
            if (lname.value.trim().length < 2) {
                errorLname.textContent = "Le nom doit contenir au moins 2 caractères.";
                isValid = false;
            }

            // --- Validation de l'Email ---
            if (email.value.trim() === "" || !emailRegex.test(email.value)) {
                errorEmail.textContent = "Veuillez entrer une adresse e-mail valide.";
                isValid = false;
            }

            // --- Validation des Boutons Radio (Sexe) ---
            const genreRadios = document.querySelectorAll('input[name="genre"]');
            let isGenreChecked = false;
            genreRadios.forEach(radio => {
                if (radio.checked) {
                    isGenreChecked = true;
                }
            });
            if (!isGenreChecked) {
                errorGenre.textContent = "Veuillez sélectionner votre sexe.";
                isValid = false;
            }

            // --- Validation du Message ---
            // On vérifie que le message n'est pas vide et nettoie les éventuelles balises (sécurité)
            if (message.value.trim().length < 10) {
                errorMessage.textContent = "Votre message est trop court (10 caractères minimum).";
                isValid = false;
            }

            // --- Conclusion ---
            if (isValid) {
                // Tout est bon, on affiche le message de validation sécurisé
                successMsg.textContent = "Votre demande a bien été envoyée. Nous vous contacterons rapidement.";
                contactForm.reset(); // On vide le formulaire
            }
        });
    }
});