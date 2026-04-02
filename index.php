<?php
require 'config.php';

$req = $db->query("SELECT * FROM buzz ORDER BY date_publication DESC");
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Buzz du moment</title>
    <link rel="stylesheet" href="styles/styles.css">
</head>
<body>

<header>
    
    <h1>Buzz du moment</h1>
    <nav>
        <a href="ajouter.php">Ajoute ton buzz hoo!</a>
        <a href="apropos.php">À propos</a>
    </nav>
</header>


<div class="container">

<?php while ($buzz = $req->fetch()) : ?>
    <div class="buzz">
        <h3><?= htmlspecialchars($buzz['titre']) ?></h3>
        <img src="images/<?= htmlspecialchars($buzz['image']) ?>" alt="Image buzz">
        <p><?= htmlspecialchars($buzz['description']) ?></p>
        <a href="<?= htmlspecialchars($buzz['lien_source']) ?>" target="_blank">
            Voir la source
        </a>
    </div>
<?php endwhile; ?>

</div>
<br>
<br>
<footer>
    <p>© <?= date('Y') ?> - Projet Buzz_simplon | Yoh Bi Nene</p>
</footer>

</body>
</html>