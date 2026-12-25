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
    <nav></nav>
</header>
<main>
    <h1>Administration</h1>
    <p class="lead">6 cours, 18 leçons, 20 inscriptions, 1 brouillon. <a href="index.html">Se déconnecter</a></p>
    <details class="box wide">
        <summary>Ajouter un cours</summary>
        <form><label>Titre<input type="text" name="titre" required></label><label>Description<textarea
                    name="description" required></textarea></label><label>Formateur<input type="text" name="formateur"
                    required></label><label>Catégorie<select name="categorie_id">
                    <option value="1">Web</option>
                    <option value="2">Bases de données</option>
                    <option value="3">DevOps</option>
                </select></label><label>Niveau<select name="niveau">
                    <option value="debutant">Débutant</option>
                    <option value="intermediaire">Intermédiaire</option>
                    <option value="avance">Avancé</option>
                </select></label><label>Langue<select name="langue">
                    <option value="fr">Français</option>
                    <option value="en">Anglais</option>
                    <option value="ar">Arabe</option>
                </select></label><label>Durée (heures)<input type="number" name="duree_heures" required step="0.5"
                    min="0.5"></label><label>Prix (DH)<input type="number" name="prix" required
                    min="0"></label><label>État<select name="etat">
                    <option value="brouillon">Brouillon</option>
                    <option value="publié">Publié</option>
                </select></label><button class="btn">Enregistrer le cours</button></form>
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
            <tr>
                <td>PHP 8 & PDO Fondamentaux<details>
                        <summary>Leçons</summary>
                        <ol>
                            <li>Installation et environnement PHP<span>25 min</span></li>
                            <li>Variables, tableaux et fonctions<span>40 min</span></li>
                            <li>Connexion sécurisée avec PDO<span>50 min</span></li>
                        </ol>
                    </details>
                </td>
                <td>Web</td>
                <td>199 DH</td>
                <td>4</td>
                <td><span class="state ">publié</span></td>
            </tr>
            <tr>
                <td>MySQL Avancé & Indexation<details>
                        <summary>Leçons</summary>
                        <ol>
                            <li>Types de données et clés<span>30 min</span></li>
                            <li>Index B-Tree et EXPLAIN<span>45 min</span></li>
                            <li>Transactions et niveaux d’isolation<span>40 min</span></li>
                        </ol>
                    </details>
                </td>
                <td>Bases de données</td>
                <td>249 DH</td>
                <td>4</td>
                <td><span class="state ">publié</span></td>
            </tr>
            <tr>
                <td>API REST avec Symfony<details>
                        <summary>Leçons</summary>
                        <ol>
                            <li>Routing et contrôleurs JSON<span>35 min</span></li>
                            <li>Validation et gestion d’erreurs<span>45 min</span></li>
                            <li>Authentification et rôles<span>55 min</span></li>
                        </ol>
                    </details>
                </td>
                <td>Web</td>
                <td>399 DH</td>
                <td>3</td>
                <td><span class="state ">publié</span></td>
            </tr>
            <tr>
                <td>Docker pour Développeurs<details>
                        <summary>Leçons</summary>
                        <ol>
                            <li>Premier Dockerfile<span>25 min</span></li>
                            <li>Volumes et persistance MySQL<span>35 min</span></li>
                            <li>Orchestration avec Compose<span>40 min</span></li>
                        </ol>
                    </details>
                </td>
                <td>DevOps</td>
                <td>179 DH</td>
                <td>4</td>
                <td><span class="state ">publié</span></td>
            </tr>
            <tr>
                <td>Modélisation MERISE & UML<details>
                        <summary>Leçons</summary>
                        <ol>
                            <li>Entités, associations et cardinalités<span>30 min</span></li>
                            <li>Passage du MCD au MLD<span>35 min</span></li>
                            <li>Normalisation jusqu’à la 3FN<span>30 min</span></li>
                        </ol>
                    </details>
                </td>
                <td>Bases de données</td>
                <td>129 DH</td>
                <td>3</td>
                <td><span class="state ">publié</span></td>
            </tr>
            <tr>
                <td>CI/CD avec GitHub Actions<details>
                        <summary>Leçons</summary>
                        <ol>
                            <li>Structure d’un workflow YAML<span>20 min</span></li>
                            <li>Exécution des tests automatisés<span>35 min</span></li>
                            <li>Déploiement sécurisé par secrets<span>40 min</span></li>
                        </ol>
                    </details>
                </td>
                <td>DevOps</td>
                <td>219 DH</td>
                <td>2</td>
                <td><span class="state draft">brouillon</span></td>
            </tr>
        </table>
    </div>
    <h2>Catégories</h2>
    <ul>
        <li><b>Web</b> : Développement frontend, backend et architecture web</li>
        <li><b>Bases de données</b> : Modélisation relationnelle, SQL et optimisation</li>
        <li><b>DevOps</b> : Conteneurisation, CI/CD et administration système</li>
    </ul>
</main>

</html>