<?php
session_start();
require_once "./config/database.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: signin.php");
    exit;
}


$niveaux = ["debutant" => "Débutant", "intermediaire" => "Intermédiaire", "avance" => "Avancé"];
$langues = ["fr" => "Français", "en" => "Anglais", "ar" => "Arabe"];
$etats = ["brouillon" => "Brouillon", "publié" => "Publié"];

$categories = $pdo->query("SELECT * FROM categories ORDER BY id")->fetchAll();
$catIds = array_map("intval", array_column($categories, "id"));

$errors = [];
$old = [];

// ========== Add a course ==========
if ($_SERVER["REQUEST_METHOD"] === "POST") {
 

    foreach (["titre", "description", "formateur", "categorie_id", "niveau", "langue", "duree_heures", "prix", "etat"] as $field) {
        $old[$field] = $_POST[$field] ?? "";
    }

    if ($old["titre"] === "") $errors[] = "Le titre est obligatoire.";
    if ($old["description"] === "") $errors[] = "La description est obligatoire.";
    if ($old["formateur"] === "") $errors[] = "Le formateur est obligatoire.";
    if (!in_array((int) $old["categorie_id"], $catIds, true)) $errors[] = "Catégorie invalide.";
    if (!isset($niveaux[$old["niveau"]])) $errors[] = "Niveau invalide.";
    if (!isset($langues[$old["langue"]])) $errors[] = "Langue invalide.";
    if (!isset($etats[$old["etat"]])) $errors[] = "État invalide.";
    if (!is_numeric($old["duree_heures"]) || $old["duree_heures"] <= 0) $errors[] = "Durée invalide.";
    if (!is_numeric($old["prix"]) || $old["prix"] < 0) $errors[] = "Prix invalide.";

    if (!$errors) {
        $stmt = $pdo->prepare(
            "INSERT INTO courses (titre, description, formateur, categorie_id, niveau, langue, duree_heures, prix, etat, date_publication)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)"
        );
        $stmt->execute([
            $old["titre"], $old["description"], $old["formateur"], (int) $old["categorie_id"],
            $old["niveau"], $old["langue"], $old["duree_heures"], $old["prix"], $old["etat"],
            date("Y-m-d"),
        ]);

        header("Location: admin.php");
        exit;
    }
}

// ========== Data for the page 
$courses = $pdo->query(
    "SELECT cou.*, cat.nom as categorie_nom,
            (SELECT COUNT(*) from enrollments e where e.cours_id = cou.id) as nb_inscrits
     from courses cou
     join categories cat ON cat.id = cou.categorie_id
     ORDER BY cou.id"
)->fetchAll();

$lessons = [];
foreach ($pdo->query("SELECT * FROM lessons ORDER BY id") as $l) {
    $lessons[$l["cours_id"]][] = $l;
}

$nbLessons = $pdo->query("SELECT count(*) from lessons")->fetchColumn();
$nbInscriptions = $pdo->query("SELECT count(*) from enrollments")->fetchColumn();
$nbBrouillons = count(array_filter($courses, fn($c) => $c["etat"] === "brouillon"));



function options(array $list, $selected)
{
    foreach ($list as $value => $label) {
        $sel = (string) $value === (string) $selected ? " selected" : "";
        echo '<option value="' . $value .'"'.$sel.'>'.$label . '</option>';
    }
}
?>
<!doctype html>
<html lang="fr">
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Admin | Skill Nest</title>
<link
    href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:wght@700&family=Figtree:wght@400;600&display=swap"
    rel="stylesheet">
<link rel="stylesheet" href="style.css">
<header><a class="logo" href="index.php">Skill Nest</a>
    <nav><a href="logout.php">Se déconnecter</a></nav>
</header>
<main>
    <h1>Administration</h1>
    <p class="lead"><?= count($courses) ?> cours, <?= $nbLessons ?> leçons, <?= $nbInscriptions ?> inscriptions, <?= $nbBrouillons ?> brouillon(s).</p>

    <details class="box wide" <?= $errors ? "open" : "" ?>>
        <summary>Ajouter un cours</summary>
        <?php foreach ($errors as $error): ?>
            <p class="error-msg"><?= $error ?></p>
        <?php endforeach; ?>
        <form method="post" action="admin.php">
            <input type="hidden" name="csrf" value="<?= $_SESSION["csrf"] ?>">
            <label>Titre<input type="text" name="titre" value="<?= $old["titre"] ?? "" ?>" required></label>
            <label>Description<textarea name="description" required><?= $old["description"] ?? "" ?></textarea></label>
            <label>Formateur<input type="text" name="formateur" value="<?= $old["formateur"] ?? "" ?>" required></label>
            <label>Catégorie<select name="categorie_id">
                <?php options(array_column($categories, "nom", "id"), $old["categorie_id"] ?? ""); ?>
            </select></label>
            <label>Niveau<select name="niveau"><?php options($niveaux, $old["niveau"] ?? ""); ?></select></label>
            <label>Langue<select name="langue"><?php options($langues, $old["langue"] ?? ""); ?></select></label>
            <label>Durée (heures)<input type="number" name="duree_heures" step="0.5" min="0.5" value="<?= $old["duree_heures"] ?? "" ?>" required></label>
            <label>Prix (DH)<input type="number" name="prix" min="0" value="<?= $old["prix"] ?? "" ?>" required></label>
            <label>État<select name="etat"><?php options($etats, $old["etat"] ?? ""); ?></select></label>
            <button class="btn">Enregistrer le cours</button>
        </form>
    </details>

    <div class="scroll">
        <table>
            <tr>
                <th>Cours</th>
                <th>Catégorie</th>
                <th>Prix</th>
                <th>Inscrits</th>
                <th>État</th>
            </tr>
            <?php foreach ($courses as $course): ?>
                <tr>
                    <td><?= $course["titre"] ?>
                        <details>
                            <summary>Leçons</summary>
                            <ol>
                                <?php foreach ($lessons[$course["id"]] ?? [] as $l): ?>
                                    <li><?= $l["titre"] ?><span><?= $l["duree_minutes"] ?> min</span></li>
                                <?php endforeach; ?>
                            </ol>
                        </details>
                    </td>
                    <td><?= $course["categorie_nom"] ?></td>
                    <td><?= $course["prix"] ?> DH</td>
                    <td><?= $course["nb_inscrits"] ?></td>
                    <td><span class="state <?= $course["etat"] === "brouillon" ? "draft" : "" ?>"><?= $course["etat"] ?></span></td>
                </tr>
            <?php endforeach; ?>
        </table>
    </div>

    <h2>Catégories</h2>
    <ul>
        <?php foreach ($categories as $c): ?>
            <li><b><?= $c["nom"] ?></b> : <?= $c["description"] ?? "" ?></li>
        <?php endforeach; ?>
    </ul>
</main>

</html>