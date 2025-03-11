document.addEventListener("DOMContentLoaded", function() {
    console.log("✅ objets.js chargé correctement !");

    // Gestion du menu ⋮
    document.querySelectorAll(".menu-button").forEach(button => {
        button.addEventListener("click", function(event) {
            event.stopPropagation();
            let menu = this.nextElementSibling;
            menu.classList.toggle("show");
            console.log("📌 Menu ouvert !");
        });
    });

    document.addEventListener("click", function() {
        document.querySelectorAll(".menu-content").forEach(menu => {
            menu.classList.remove("show");
        });
    });

    // Gestion des pop-ups (Voir & Modifier)
    document.querySelectorAll(".open-modal").forEach(button => {
        button.addEventListener("click", function(event) {
            event.stopPropagation();
            let modalId = this.getAttribute("data-target");
            let modal = document.getElementById(modalId);
            if (modal) {
                console.log("🟢 Ouverture du pop-up :", modalId);
                modal.style.display = "flex";
            } else {
                console.error("❌ ERREUR : Pop-up non trouvé !", modalId);
            }
        });
    });

    document.querySelectorAll(".close-modal").forEach(button => {
        button.addEventListener("click", function() {
            let modal = this.closest(".popup-overlay");
            if (modal) {
                modal.style.display = "none";
            }
        });
    });
});
