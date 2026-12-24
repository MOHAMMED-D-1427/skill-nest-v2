<?php
require_once "connection.php";

$data = $pdo->query("SELECT * FROM courses")->fetchAll();

$category = $_GET["cat"] ?? "0";

?>

<!doctype html>
<html lang="fr">
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width,initial-scale=1">
        <title>Cours | Skill Nest</title>
        <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:wght@700&family=Figtree:wght@400;600&display=swap" rel="stylesheet">
        <link rel="stylesheet" href="style.css">

<body>
    
    <header><a class="logo" href="index.php">Skill Nest</a>
    <nav><a href="index.php">Cours</a><a href="signin.php">Se connecter</a><a class="btn" href="signup.php">Créer un compte</a></nav>
</header>
    <main>
        <h1>Apprenez à construire pour de vrai | <?= $category ?></h1>
        <p class="lead">Web, bases de données et DevOps, leçon par leçon.</p>
        <div class="filters">
            <fieldset>
                <legend>Catégorie</legend>
                <label><input type="radio" name="cat" id="all-c" <?= $category=="0"?"checked":"" ?> onchange="this.form.submit()"><a href="?cat=0">Toutes</a> 
                            </label>
                <label><a href="?cat=1"><input type="radio" name="cat" id="f-web" <?= $category==1?"checked":"" ?>>Web </label></a>
                <label><a href="?cat=2"><input type="radio" name="cat" id="f-bdd" <?= $category==2?"checked":"" ?>>Bases de données</a></label>
                <label><a href="?cat=3"><input type="radio" name="cat" id="f-devops" <?= $category==3?"checked":"" ?>>DevOps</a></label>
            </fieldset>
            
        </div>

        <div class="grid">
            <!-- ==================================================== -->
            <?php foreach($data as $course): ?>
                <article class="card web debutant">
                    <?php $cat = $pdo->query("SELECT * FROM categories WHERE id = {$course['categorie_id']}")->fetch(); ?>
                    <!-- ===================  -->
                    <p class="tag"><?=  $cat["nom"] ?>, <?= $course["niveau"] ?></p>
                    <h2><?= $course["titre"] ?></h2>
                    
                    <p><?= $course["description"] ?></p>
                    <p class="meta"><?= $course["formateur"] ?><br><?= $course["duree_heures"] ?> h, 999 inscrits, note <?= $course["note"] ?></p>
                    <details>
                        <summary>Voir les détails</summary>
                        <p>En <?= $course["langue"]?>, <?= $course["etat"]?> le <?= $course["date_publication"] ?></p>
                    <!-- =================== Show Lessons -->
                    <?php $lessons = $pdo->query("SELECT * FROM lessons WHERE cours_id = {$course['id']}")->fetchAll(); ?>

                        <?php foreach($lessons as $l): ?>
                            <ol>
                                <li><?= $l["titre"]?><span><?= $l["duree_minutes"]?> min</span></li>
                            </ol>
                        <?php endforeach; ?>

                    </details>
                    <footer><strong><?= $course["prix"]?> DH</strong><a class="btn" href="signin.php">S’inscrire</a></footer>
                </article>
            <?php endforeach; ?>
            <!-- ========================== ==========================-->
        </div>
        <p class="empty">Aucun cours ne correspond. Choisissez « Toutes » ou « Tous » pour élargir la recherche.</p>
    </main>

</body>
</html>