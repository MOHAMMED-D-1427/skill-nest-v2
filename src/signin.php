<?php
session_start();

require "./config/database.php";

$errors = $_SESSION["flash_errors"] ?? [];
$email = $_SESSION["old_email"] ?? "";
unset($_SESSION["flash_errors"], $_SESSION["old_email"]);

if ($_SERVER["REQUEST_METHOD"] === "POST") {
  $postErrors = [];

  $email = $_POST["email"] ?? "";
  $password = $_POST["password"] ?? "";

  if ($email === "") {
    $postErrors["email"] = "L'e-mail est obligatoire.";
  } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $postErrors["email"] = "L'e-mail n'est pas valide.";
  }

  if ($password === "") {
    $postErrors["password"] = "Le mot de passe est obligatoire.";
  }

  if (!$postErrors) {
    $stm = $pdo->prepare("SELECT id, email, mot_de_passe, role FROM users WHERE email = ?");
    $stm->execute([$email]);
    $user = $stm->fetch(PDO::FETCH_ASSOC);

    if ($user && $user["role"] == "admin" && password_verify($password, $user["mot_de_passe"])) { 
      session_regenerate_id(true);
      $_SESSION["user_id"] = $user["id"];
      $_SESSION["email"] = $user["email"];

      header("Location: admin.php");
      exit;
    }else if ($user && password_verify($password, $user["mot_de_passe"])) { //  && password_verify($password, $user["mot_de_passe"])
      session_regenerate_id(true);
      $_SESSION["user_id"] = $user["id"];
      $_SESSION["email"] = $user["email"];

      header("Location: dashboard.php");
      exit;
    }

    $postErrors["login"] = "E-mail ou mot de passe incorrect.";
  }

  $_SESSION["flash_errors"] = $postErrors;
  $_SESSION["old_email"] = $email;
  header("Location: signin.php");
  exit;
}
?>
<!doctype html>
<html lang="fr">
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Connexion | Skill Nest</title>
  <link
    href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:wght@700&family=Figtree:wght@400;600&display=swap"
    rel="stylesheet" />
  <link rel="stylesheet" href="style.css" />
  <header>
    <a class="logo" href="index.php">Skill Nest</a>
    <nav>
      <a href="index.php">Cours</a><a href="signin.php">Se connecter</a><a class="btn" href="signup.php">Créer un compte</a>
    </nav>
  </header>
  <main>
    <form class="box" method="post" action="signin.php">
      <h1>Se connecter</h1>

      <?php if (isset($errors["login"])): ?>
        <p class="error-msg"><?= htmlspecialchars($errors["login"], ENT_QUOTES, "UTF-8") ?></p>
      <?php endif; ?>

      <label>E-mail
        <input
          type="email"
          name="email"
          value="<?= htmlspecialchars($email, ENT_QUOTES, "UTF-8") ?>"
          required />
      </label>

      <?php if (isset($errors["email"])): ?>
        <p class="error-msg"><?= htmlspecialchars($errors["email"], ENT_QUOTES, "UTF-8") ?></p>
      <?php endif; ?>

      <label>Mot de passe<input name="password" required /></label>

      <?php if (isset($errors["password"])): ?>
        <p class="error-msg"><?= htmlspecialchars($errors["password"], ENT_QUOTES, "UTF-8") ?></p>
      <?php endif; ?>

      <button class="btn">Se connecter</button>
      <p>Pas de compte ? <a href="signup.php">Créer un compte</a></p>
    </form>
  </main>
</html>
