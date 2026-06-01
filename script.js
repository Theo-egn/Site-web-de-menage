document.addEventListener("DOMContentLoaded", () => {

    const btn = document.getElementById("btnDevis");
    const resultat = document.getElementById("resultatDevis");

    btn.addEventListener("click", () => {

        // Suppression anciennes erreurs
        document.querySelectorAll(".erreur-message").forEach(el => el.remove());

        const champsObligatoires = [
            document.querySelector('input[placeholder="Prénom"]'),
            document.querySelector('input[placeholder="Nom"]'),
            document.querySelector('input[type="email"]'),
            document.querySelector('input[type="tel"]'),
            document.querySelector('input[placeholder="Adresse"]'),
            document.querySelectorAll("select")[0]
        ];

        let formulaireValide = true;

        champsObligatoires.forEach(champ => {

            champ.style.borderColor = "#ced4da";

            if (champ.value.trim() === "") {

                formulaireValide = false;

                champ.style.borderColor = "red";

                const erreur = document.createElement("small");
                erreur.classList.add("erreur-message");
                erreur.style.color = "red";
                erreur.textContent = "Ce champ est obligatoire";

                champ.parentElement.appendChild(erreur);
            }
        });

        if (!formulaireValide) {
            return;
        }

        const prenom = document.querySelector('input[placeholder="Prénom"]').value;
        const nom = document.querySelector('input[placeholder="Nom"]').value;
        const entreprise = document.querySelector('input[placeholder="Nom de votre société"]').value;
        const email = document.querySelector('input[type="email"]').value;
        const telephone = document.querySelector('input[type="tel"]').value;
        const adresse = document.querySelector('input[placeholder="Adresse"]').value;
        const intervention = document.querySelectorAll("select")[0].value;
        const frequence = document.querySelectorAll("select")[1].value;
        const message = document.querySelector("textarea").value;

        resultat.innerHTML = `
            <div class="card shadow-sm border-0 mt-4">
                <div class="card-header">
                    <h4 class="mb-0">Récapitulatif de votre demande</h4>
                </div>

                <div class="card-body">

                    <p><strong>Nom :</strong> ${prenom} ${nom}</p>

                    ${
                        entreprise
                        ? `<p><strong>Entreprise :</strong> ${entreprise}</p>`
                        : ""
                    }

                    <p><strong>Email :</strong> ${email}</p>

                    <p><strong>Téléphone :</strong> ${telephone}</p>

                    <p><strong>Adresse :</strong> ${adresse}</p>

                    <p><strong>Type d'intervention :</strong> ${intervention}</p>

                    <p><strong>Fréquence :</strong> ${
                        frequence || "Non renseignée"
                    }</p>

                    <p><strong>Message :</strong></p>
                    <p>${message || "Aucun message"}</p>

                </div>
            </div>
        `;

        resultat.scrollIntoView({
            behavior: "smooth"
        });

    });

});