<?php
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // 1. Récupération des champs du formulaire
    $name = htmlspecialchars($_POST['name']);
    $email = htmlspecialchars($_POST['email']);
    $subject = htmlspecialchars($_POST['subject']);
    $message = htmlspecialchars($_POST['message']);

    // 2. Configuration de l'email
    $to = "jordansimokengne@gmail.com"; // Remplace par ton adresse Gmail
    $full_subject = "Formulaire de contact: $subject";
    $body = "Nom: $name\nEmail: $email\n\nMessage:\n$message";

    $headers = "From: $email\r\n" .
               "Reply-To: $email\r\n";

    // 3. Envoi
    if (mail($to, $full_subject, $body, $headers)) {
        echo "✅ Message envoyé avec succès.";
    } else {
        echo "❌ Erreur lors de l'envoi. Vérifie la configuration de l'hébergeur.";
    }
}
?>
