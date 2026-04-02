<?php
require 'config.php';

$titre = $_POST['titre'];
$description = $_POST['description'];
$lien = $_POST['lien'];

/* --- Sécurité upload pour eviter les probleme de fichier indesirables --- */

if ($_FILES['image']['error'] !== 0) {
    die("Erreur upload");
}

if ($_FILES['image']['size'] > 2 * 1024 * 1024) {
    die("Image trop lourde (2Mo max)");
}

$extensions_autorisees = ['jpg', 'jpeg', 'png', 'gif'];
$extension = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));

if (!in_array($extension, $extensions_autorisees)) {
    die("Format non autorisé");
}

$nom_image = uniqid('buzz_', true) . '.' . $extension;
$destination = "images/" . $nom_image;

if (!move_uploaded_file($_FILES['image']['tmp_name'], $destination)) {
    die("Échec upload");
}

/* --- Insertion DB --- */
$sql = "INSERT INTO buzz (titre, image, description, lien_source)
        VALUES (?, ?, ?, ?)";

$stmt = $db->prepare($sql);
$stmt->execute([$titre, $nom_image, $description, $lien]);

header("Location: index.php");
