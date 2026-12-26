<?php
session_start();

require "./config/database.php";

$cours = (int) ($_GET["cours"] ?? 0);

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $cours = (int) ($_GET["cours"] ?? 0);

    $nom = trim($_POST["nom"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";
    $errors = [];

    if ($nom === "") {
        $errors["nom"] = "Le nom est obligatoire.";
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors["email"] = "L'e-mail n'est pas valide.";
    }
    if (strlen($password) < 8) {
        $errors["password"] = "Le mot de passe doit contenir au moins 8 caractères.";
    }

    if (!$errors) {
        $stm = $pdo->prepare("SELECT id FROM users WHERE email = ?");
        $stm->execute([$email]);
        if ($stm->fetch()) {
            $errors["email"] = "Cet e-mail est déjà utilisé.";
        }
    }

    if (!$errors) {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $stm = $pdo->prepare("INSERT INTO users (nom, email, mot_de_passe) VALUES (?, ?, ?)");
        $stm->execute([$nom, $email, $hash]);
        $user_id = $pdo->lastInsertId();
        
        if($cours > 0){
            $stm2 = $pdo->prepare("INSERT INTO enrollments (cours_id, user_id) VALUES (?, ?)");
            $stm2->execute([$cours, $user_id]);
        }

        session_regenerate_id(true);
        $_SESSION["user_id"] = $user_id;
        $_SESSION["nom"] = $nom;

        header("Location: dashboard.php");
        exit;
    }

    $_SESSION["signup_errors"] = $errors;
    $_SESSION["signup_old"] = ["nom" => $nom, "email" => $email];
    header("Location: signup.php?cours=$cours");
    exit;
}

$errors = $_SESSION["signup_errors"] ?? [];
$old = $_SESSION["signup_old"] ?? [];
unset($_SESSION["signup_errors"], $_SESSION["signup_old"]);
?>

<!doctype html>
<html lang="fr">
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Inscription | Skill Nest</title>
<link
    href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:wght@700&family=Figtree:wght@400;600&display=swap"
    rel="stylesheet">
<link rel="stylesheet" href="style.css">
<header><a class="logo" href="index.php">Skill Nest</a>
    <nav><a href="index.php">Cours</a><a
            href="signin.php">Se connecter</a><a class="btn" href="signup.php">Créer un compte</a></nav>
</header>
<main>
    <form class="box" method="post" action="signup.php?cours=<?= $cours ?>">
        <h1>Créer un compte <?= $cours ?></h1>
        <?php foreach ($errors as $error): ?>
            <p class="error-msg"><?= htmlspecialchars($error) ?></p>
        <?php endforeach; ?>
        <label>Nom complet<input type="text" name="nom" value="<?= htmlspecialchars($old["nom"] ?? "") ?>"></label>
        <label>E-mail<input name="email" value="<?= htmlspecialchars($old["email"] ?? "") ?>"></label>
        <label>Mot de passe (8 caractères minimum)<input type="password" name="password" ></label>
        <button class="btn">Créer mon compte</button>
        <p>Déjà inscrit ? <a href="signin.php">Se connecter</a></p>
    </form>
</main>

</html>