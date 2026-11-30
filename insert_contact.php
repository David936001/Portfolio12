<?php
// insert_contact.php – Insère les données du formulaire dans la table user
require_once 'db.php';

// Vérifier que la requête vient bien d'un POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: contact.html');
    exit;
}

// Récupérer et nettoyer les données
$nom       = trim($_POST['nom']       ?? '');
$prenom    = trim($_POST['prenom']    ?? '');
$email     = trim($_POST['email']     ?? '');
$telephone = trim($_POST['telephone'] ?? '');

// Validation basique
if ($nom === '' || $prenom === '' || $email === '' || $telephone === '') {
    die('Tous les champs sont obligatoires.');
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    die('Adresse email invalide.');
}

// Insertion en base
try {
    $stmt = $pdo->prepare(
        "INSERT INTO user (nom, prenom, email, telephone)
         VALUES (:nom, :prenom, :email, :telephone)"
    );

    $stmt->execute([
        ':nom'       => $nom,
        ':prenom'    => $prenom,
        ':email'     => $email,
        ':telephone' => $telephone
    ]);

    // Succès → redirection avec message
    header('Location: contact.html?success=1');
    exit;

} catch (PDOException $e) {
    die('Erreur lors de l\'enregistrement : ' . $e->getMessage());
}