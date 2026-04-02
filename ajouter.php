<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Ajouter un buzz</title>
    <link rel="stylesheet" href="styles/styles.css">
</head>
<body>

<header>
    <h1>Buzz du moment</h1>
    <nav>
        <a href="index.php">Les News du moment</a>
        <a href="apropos.php">À propos</a>
    </nav>
</header>

<div class="container">

    <h2>Ajouter un buzz</h2>

    <form action="traitement.php" method="post" enctype="multipart/form-data" class="form-buzz">
        <label for="titre">Titre :</label>
        <input type="text" id="titre" name="titre" placeholder="Titre" required>

        <label for="image">Image :</label>
        <input type="file" id="image" name="image" required>

        <label for="description">Description :</label>
        <textarea id="description" name="description" maxlength="250" placeholder="Description (250 caractères max)" required></textarea>

        <label for="lien">Lien source :</label>
        <input type="url" id="lien" name="lien" placeholder="Lien source" required>

        <button type="submit">Enregistrer</button>
    </form>

</div>

<footer>
    <p>© <?= date('Y') ?> - Projet Buzz_simplon |Yoh Bi Nene</p>
</footer>

</body>
</html>