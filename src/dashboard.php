<?php

session_start();

if(!($_SESSION["user_id"] ?? false)){   
    header("Location: signin.php");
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
    <section class="box wide">
        <h2>PHP 8 & PDO Fondamentaux</h2><progress max="3" value="2"></progress>
        <ol>
            <li>Installation et environnement PHP<span>25 min</span></li>
            <li>Variables, tableaux et fonctions<span>40 min</span></li>
            <li>Connexion sécurisée avec PDO<span>50 min</span></li>
        </ol>
    </section>
    <!-- ============= -->

</main>

</html>