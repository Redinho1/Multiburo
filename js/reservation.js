document.addEventListener("DOMContentLoaded", () => {
  const form = document.getElementById("reservationForm");
  const res = document.getElementById("resultatMessage");

  const dateDebutInput = document.getElementById("date_debut");
  const dateFinInput = document.getElementById("date_fin");

  // --- Gestion automatique de date_fin ---
  dateDebutInput.addEventListener("change", () => {
    const debut = new Date(dateDebutInput.value);
    const fin = new Date(dateFinInput.value);

    if (fin < debut) {
      dateFinInput.value = dateDebutInput.value;
    }

    dateFinInput.min = dateDebutInput.value;
  });

  dateFinInput.addEventListener("change", () => {
    const debut = new Date(dateDebutInput.value);
    const fin = new Date(dateFinInput.value);

    if (fin < debut) {
      dateFinInput.value = dateDebutInput.value;
    }
  });

  if (!form) return;

  form.addEventListener("submit", async (e) => {
    e.preventDefault(); // Empêche le rechargement de la page

    const formData = new FormData(form);
    const selected = document.querySelector("input[name='selected_bureau']:checked");

    if (!selected) {
      res.textContent = "Veuillez sélectionner un bureau avant d'envoyer.";
      res.style.color = "red";
      return;
    }

    formData.append("selected_bureau", selected.value);

    try {
      const response = await fetch("reservation.php", {
        method: "POST",
        body: formData
      });

      const result = await response.json();

      res.textContent = result.message || "Aucune réponse du serveur.";
      res.style.color = result.success ? "green" : "red";

      if (result.success && result.redirect) {
        setTimeout(() => {
          window.location.href = result.redirect;
        }, 5000);
      }
    } catch (err) {
      res.textContent = "Erreur lors de la communication avec le serveur.";
      res.style.color = "red";
    }
  });
});
