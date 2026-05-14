<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Sécurisation des entrées
    $name = htmlspecialchars(trim($_POST["name"]));
    $phone = htmlspecialchars(trim($_POST["phone"]));
    $message = htmlspecialchars(trim($_POST["message"]));

    // Validation côté serveur
    if (strlen($name) < 2 || !preg_match("/^[0-9]{9,15}$/", $phone) || strlen($message) < 10) {
        die("Erreur : données invalides.");
    }

    // Exemple : envoi par email
    $to = "tonemail@example.com"; // Remplace par ton adresse
    $subject = "Nouveau message du formulaire de contact";
    $body = "Nom: $name\nTéléphone: $phone\nMessage:\n$message";
    $headers = "From: noreply@tonsite.com";

    if (mail($to, $subject, $body, $headers)) {
        echo "Message envoyé avec succès.";
    } else {
        echo "Erreur lors de l'envoi du message.";
    }
}
?>
