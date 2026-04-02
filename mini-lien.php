<?php
if (isset($_GET['nom']) && isset($_GET['telephone'])) {

    $nom = $_GET['nom'];
    $telephone = $_GET['telephone'];

    echo "Bonjour " . $nom . "<br>";
    echo "Votre téléphone est : " . $telephone;

}
?> 