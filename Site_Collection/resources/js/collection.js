

document.addEventListener("DOMContentLoaded", function() {
    console.log("JavaScript chargé !");

    //  formulaire pop-up (Création)
    const showFormBtn = document.getElementById("showForm");
    const hideFormBtn = document.getElementById("hideForm");
    const formPopup = document.getElementById("collectionForm");


    if (showFormBtn && hideFormBtn && formPopup) {
        showFormBtn.addEventListener("click", function() {
            formPopup.style.display = "flex";
        });


        hideFormBtn.addEventListener("click", function() {
            formPopup.style.display = "none";
        });
    }


    //  pop-ups  modification
    document.querySelectorAll(".open-modal").forEach(button => {
        button.addEventListener("click", function() {
            let targetId = this.getAttribute("data-target");
            document.getElementById(targetId).style.display = "flex";
        });
    });


    document.querySelectorAll(".close-modal").forEach(button => {
        button.addEventListener("click", function() {
            this.closest(".popup-overlay").style.display = "none";
        });
    });
});
