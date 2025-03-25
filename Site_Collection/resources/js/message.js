document.addEventListener("DOMContentLoaded", function () {
    console.log("✅ messages.js chargé correctement !");

    // Fonction pour auto-scroll vers le bas des messages
    function scrollToBottom() {
        const messagesList = document.getElementById("messages-list");
        if (messagesList) {
            messagesList.scrollTop = messagesList.scrollHeight;
        }
    }

    const form = document.querySelector(".message-form form");
    const messagesList = document.getElementById("messages-list");

    if (!form || !messagesList) return;

    scrollToBottom();

    // 📩 Envoi de message en AJAX
    form.addEventListener("submit", function (e) {
        e.preventDefault();

        const formData = new FormData(form);
        const messageInput = document.getElementById("message");
        const csrfToken = document.querySelector('input[name="_token"]').value;

        if (!messageInput.value.trim()) return;

        fetch(form.action, {
            method: "POST",
            headers: {
                "Accept": "application/json",
                "X-CSRF-TOKEN": csrfToken
            },
            body: formData
        })
            .then(response => response.json())
            .then(data => {
                if (data.success && data.message) {
                    const msg = data.message;
                    const messageElement = document.createElement("div");
                    messageElement.classList.add("message");
                    messageElement.classList.add(msg.is_owner ? "sent" : "received");

                    messageElement.innerHTML = `
                    <div class="message-info">
                        <strong>${msg.user_name}</strong>
                        <span class="message-time">${msg.created_at}</span>
                    </div>
                    <p class="message-text">${msg.content}</p>
                `;

                    messagesList.appendChild(messageElement);
                    scrollToBottom();
                    messageInput.value = "";
                }
            })
            .catch(error => console.error("❌ Erreur AJAX:", error));
    });

    // 🔁 Gestion des popups pour le Troc (collections & objets)
    console.log("📦 JS des popups Troc activé");

    document.querySelectorAll(".open-modal").forEach(button => {
        button.addEventListener("click", function () {
            const modalId = this.getAttribute("data-target");
            const modal = document.getElementById(modalId);
            if (modal) {
                modal.style.display = "flex";
            } else {
                console.error("❌ Pop-up non trouvée:", modalId);
            }
        });
    });

    document.querySelectorAll(".close-modal").forEach(button => {
        button.addEventListener("click", function () {
            const modal = this.closest(".popup-overlay");
            if (modal) {
                modal.style.display = "none";
            }
        });
    });
});
