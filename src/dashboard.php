<?php

require "./config/database.php";


session_start();

if(!($_SESSION["user_id"] ?? false)){   
    header("Location: signin.php");
    exit;
}

$user_id = $_SESSION['user_id'];

$courses = $pdo->query("SELECT c.*, e.progression prog from courses c join enrollments e 
on c.id=e.cours_id where e.user_id=$user_id");


// ====================================
$catId = (int) ($_GET["cat"] ?? 0);            


$categories = $pdo->query("SELECT id, nom FROM categories ORDER BY id")->fetchAll();

$sql = "SELECT cou.*, cat.nom AS categorie_nom
        FROM courses cou
        JOIN categories cat ON cat.id = cou.categorie_id where  
        not exists (SELECT 1 from enrollments e where e.cours_id=cou.id)";
$params = [];

if ($catId > 0) {
    $sql .= " AND cou.categorie_id = ?";
    $params[] = $catId;
}

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$data = $stmt->fetchAll();

// ============================ Subscribe
$course = (int) ($_GET["cours"] ?? 0);  

if($course){
    $stm = $pdo->prepare("INSERT INTO enrollments (user_id, cours_id) VALUES (?, ?)");
    $stm->execute([$user_id, $course]);
    header("Location: dashboard.php");
    exit;
}


?>


<!doctype html>
<html lang="fr">
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Mes cours | Skill Nest</title>
<link
    href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:wght@700&family=Figtree:wght@400;600&display=swap"
    rel="stylesheet">
<link rel="stylesheet" href="style.css">
<header><a class="logo" href="index.php">Skill Nest</a>
    <nav><a href="logout.php">Se déconnecter</a></nav>
</header>
<main>
    <div>
        <h1><?= $_SESSION["nom"] ?> espace</h1>
        <h2>Mes cours</h2>
        
    </div>
    <?php foreach ($courses as $c): ?>
        <section class="box wide">
            <h2><?= $c["titre"] ?></h2><progress max="100" value="{<?= $c["prog"] ?>}"></progress>
            <!-- =================== Show Lessons -->
            <?php $lessons = $pdo->query("SELECT * FROM lessons WHERE cours_id = {$c['id']}")->fetchAll(); ?>

                <ol>
                    <?php foreach($lessons as $l): ?>
                        <li><?= $l["titre"]?><span><?= $l["duree_minutes"]?> min</span></li>
                    <?php endforeach; ?>
                </ol>

        </section>
    <?php endforeach; ?>
    
    <!-- ============= -->
    <h2>Apprenez à construire pour de vrai</h2>
    <p class="lead">Web, bases de données et DevOps, leçon par leçon.</p>
        <!-- ========== -->
        <form class="filters" method="get" action="dashboard.php">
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
                    <footer><strong><?= $course["prix"]?> DH</strong><a class="btn" href="dashboard.php?cours=<?= $course["id"]?>">S’inscrire</a></footer>
                </article>
            <?php endforeach; ?>
            <!-- ========================== ==========================-->
        </div>
        

</main>

</html>