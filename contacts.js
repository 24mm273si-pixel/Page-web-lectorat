
document.getElementById("contactForm").addEventListener("submit", function(e) {
  const name = document.getElementById("name").value.trim();
  const phone = document.getElementById("phone").value.trim();
  const message = document.getElementById("message").value.trim();

  // Vérification basique
  if (name.length < 2) {
    alert("Le nom doit contenir au moins 3 caractères.");
    e.preventDefault();
  }

  if (!/^[0-9]{9,15}$/.test(phone)) {
    alert("Le numéro de téléphone doit contenir entre 9 et 15 chiffres.");
    e.preventDefault();
  }

  if (message.length < 10) {
    alert("Le message doit contenir au moins 10 caractères.");
    e.preventDefault();
  }
});
