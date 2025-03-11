document.addEventListener("DOMContentLoaded", function () {
    console.log("✅ messages.js chargé correctement !");

    function scrollToBottom() {
        const messagesList = document.getElementById("messages-list");
        if (messagesList) {
            messagesList.scrollTop = messagesList.scrollHeight;
        }
    }

    const form = document.querySelector(".message-form form");
    const messagesList = document.getElementById("messages-list");

    if (!form) {
        console.error("❌ ERREUR : Impossible de trouver le formulaire de message !");
        return;
    }

    scrollToBottom();

    form.addEventListener("submit", function (e) {
        e.preventDefault();

        let formData = new FormData(form);
        let messageInput = document.getElementById("message");

        if (!messageInput.value.trim()) {
            console.warn("⚠️ Message vide, envoi annulé.");
            return;
        }

        let newMessage = document.createElement("div");
        newMessage.classList.add("message", "sent");
        newMessage.innerHTML = `
            <div class="message-info">
                <strong>${document.querySelector(".welcome-message span").textContent}</strong>
                <span class="message-time">À l'instant</span>
            </div>
            <p class="message-text">${messageInput.value}</p>
        `;
        messagesList.appendChild(newMessage);

        scrollToBottom();

        messageInput.value = "";

        fetch(form.action, {
            method: "POST",
            headers: {
                "X-CSRF-TOKEN": document.querySelector('input[name="_token"]').value,
                "Accept": "application/json"
            },
            body: formData
        })
            .then(response => response.json())
            .then(data => console.log("📩 Message envoyé :", data))
            .catch(error => console.error("❌ Erreur AJAX:", error));
    });
});
