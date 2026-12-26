<?php
require_once "./config/database.php";

$catId = (int) ($_GET["cat"] ?? 0);            


$categories = $pdo->query("SELECT id, nom FROM categories ORDER BY id")->fetchAll();

$sql = "SELECT cou.*, cat.nom AS categorie_nom
        FROM courses cou
        JOIN categories cat ON cat.id = cou.categorie_id";
$params = [];

if ($catId > 0) {
    $sql .= " WHERE cou.categorie_id = ?";
    $params[] = $catId;
}

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$data = $stmt->fetchAll();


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
        <h1>Apprenez à construire pour de vrai</h1>
        <p class="lead">Web, bases de données et DevOps, leçon par leçon.</p>
        <!-- ========== -->
        <form class="filters" method="get" action="index.php">
            <fieldset>
                <legend>Catégorie</legend>
                <label>
                    <input type="radio" name="cat" value="0" onchange="this.form.submit()" <?= $catId === 0 ? 'checked' : '' ?>>
                    Toutes
                </label>
                <?php foreach ($categories as $c): ?>
                    <label>
                        <input type="radio" name="cat" value="<?= (int) $c['id'] ?>" onchange="this.form.submit()" <?= $catId === (int) $c['id'] ? 'checked' : '' ?>>
                        <?= htmlspecialchars($c['nom']) ?>
                    </label>
                <?php endforeach; ?>
            </fieldset>
        </form>
        <!-- ========== -->

        <div class="grid">
            <!-- ==================================================== -->
            <?php foreach($data as $course): ?>
                <article class="card">
                    <p class="tag"><?= htmlspecialchars($course["categorie_nom"]) ?>, <?= $course["niveau"] ?></p>
                    <h2><?= $course["titre"] ?></h2>
                    
                    <p><?= $course["description"] ?></p>
                    <?php $nb_insc = $pdo->query("SELECT count(*) nb_insc from enrollments where cours_id = {$course['id']}")->fetch() ?>
                    <p class="meta"><?= $course["formateur"] ?><br><?= $course["duree_heures"] ?> h, <?= $nb_insc["nb_insc"] ?> inscrits, note <?= $course["note"] ?></p>
                    <details>
                        <summary>Voir les détails</summary>
                        <p>En <?= $course["langue"]?>, <?= $course["etat"]?> le <?= $course["date_publication"] ?></p>
                    <!-- =================== Show Lessons -->
                    <?php $lessons = $pdo->query("SELECT * FROM lessons WHERE cours_id = {$course['id']}")->fetchAll(); ?>

                        <ol>
                            <?php foreach($lessons as $l): ?>
                                <li><?= $l["titre"]?><span><?= $l["duree_minutes"]?> min</span></li>
                            <?php endforeach; ?>
                        </ol>

                    </details>
                    <footer><strong><?= $course["prix"]?> DH</strong><a class="btn" href="signup.php?cours=<?= $course["id"]?>">S’inscrire</a></footer>
                </article>
            <?php endforeach; ?>
            <!-- ========================== ==========================-->
        </div>
        
    </main>

</body>
</html>