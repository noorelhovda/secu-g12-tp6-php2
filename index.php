<?php
    session_start(); // start/resume the session to read stored data
/*
 * TP 6 - PHP (part 2) : page principale (affichage du tableau)
 *
 * NB : remplacer chaque "slide XX" par le numéro réel du slide du cours.
 */

    // Clear the session list
    if (isset($_GET['action']) && $_GET['action'] === 'annuler') { // if the URL has ?action=annuler
        unset($_SESSION['personnes'], $_SESSION['next_id']); // delete the list and the id counter
        header("Location: index.php"); // reload the page without the parameter
        exit(); // stop the script after redirecting
    }
// Démarrage de la session : permet de conserver $persons entre les pages (vu dans le slide XX)
session_start();

    $personnes = $_SESSION['personnes'] ?? []; // get the people list, or an empty array
// Tableau $persons déclaré dans index.php : tableau de tableaux associatifs
// dont les attributs sont nom, prenom, points (tableaux associatifs, vus dans le slide XX)
$persons = [
    ["nom" => "nom1", "prenom" => "prenom1", "points" => 5],
    ["nom" => "nom2", "prenom" => "prenom2", "points" => 10],
    ["nom" => "nom3", "prenom" => "prenom3", "points" => 15],
];

    // Compute summary values server-side
    $totalLines  = count($personnes); // number of rows
    $totalPoints = array_sum(array_column($personnes, 'points')); // sum of all the points
// Superglobale $_SESSION (vue dans le slide XX) :
// - 1ère visite : on enregistre le tableau initial dans la session
// - visites suivantes : on reprend le tableau de la session (avec les ajouts/suppressions faits dans les autres pages)
if (!isset($_SESSION["persons"])) {
    $_SESSION["persons"] = $persons;
} else {
    $persons = $_SESSION["persons"];
}

// Nombre de lignes : fonction native count(), vue dans le slide XX
$lignes = count($persons);

// Total des points : array_column() extrait la colonne "points", array_sum() les additionne (fonctions natives, slide XX)
$points = array_sum(array_column($persons, "points"));
?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>php test</title>
        <script src="script.js" defer></script>
        <link rel="stylesheet" href="style.css">
    </head>
    <body>
        <div class="table_container">
            <table>
                <thead>
                    <tr>
                        <th>N</th>
                        <th>First Name</th>
                        <th>Last Name</th>
                        <th>Points</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($personnes as $p): /* loop over each person */ ?>
                    <tr>
                        <td class="col_number"><?= htmlspecialchars($p['id']) /* print the id (escaped) */ ?></td>
                        <td class="col_text"><?= htmlspecialchars($p['prenom']) /* print the first name (escaped) */ ?></td>
                        <td class="col_text"><?= htmlspecialchars($p['nom']) /* print the last name (escaped) */ ?></td>
                        <td class="col_number"><?= htmlspecialchars($p['points']) /* print the points (escaped) */ ?></td>
                    </tr>
                    <?php endforeach; /* end of the people loop */ ?>
                </tbody>
            </table>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Gestion des personnes</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<!-- Conteneur principal : id="table_container", repris du TP4 -->
<div id="table_container">

            <div id="container_summary">
                <p id="p1"><?= $totalLines /* print the number of lines */ ?> line(s)</p>
                <p id="p2"></p>
                <p id="p3">Total points(s) = <?= $totalPoints /* print the total points */ ?></p>
            </div>
    <!-- Tableau : id="table_persons", repris du TP4 -->
    <table id="table_persons">
        <thead>
            <tr>
                <th>N°</th>
                <th>Nom</th>
                <th>Prénom</th>
                <th>Points</th>
                <th>Select</th>
            </tr>
        </thead>
        <tbody>
            <?php
            // Boucle foreach sur le tableau $persons ($index = position, $person = tableau associatif), vue dans le slide XX
            foreach ($persons as $index => $person) {
            ?>
            <!-- Ligne de données : classe "row" ; colonnes dans l'ordre col_number, col_text, col_text, col_number, col_chkbox -->
            <tr class="row">
                <!-- Numéro calculé dynamiquement à partir de la position ($index commence à 0, d'où + 1) -->
                <td class="col_number"><?php echo $index + 1; ?></td>
                <!-- htmlspecialchars() : échappe les caractères HTML pour éviter l'injection de code (XSS), slide XX -->
                <td class="col_text"><?php echo htmlspecialchars($person["nom"], ENT_QUOTES, "UTF-8"); ?></td>
                <td class="col_text"><?php echo htmlspecialchars($person["prenom"], ENT_QUOTES, "UTF-8"); ?></td>
                <td class="col_number"><?php echo (int) $person["points"]; ?></td>
                <td class="col_chkbox"><input type="checkbox"></td>
            </tr>
            <?php
            }
            ?>
        </tbody>
    </table>

            <div class="buttons">
                <input type="button" value="view on console" id="onConsole">
    <!-- Espace résumé (id="container_summary", repris du TP4) : id="p1" (nombre de lignes) et id="p3" (total des points) -->
    <div id="container_summary">
        <p id="p1"><?php echo $lignes; ?> ligne(s)</p>
        <p id="p2"></p>
        <p id="p3">Total point(s)= <?php echo $points; ?></p>
    </div>

                <form action="formAdd.php" method="get">
                    <button id="add_btn" type="submit">Add</button>
                </form>
    <!-- Boutons de contrôle (id="container_btn", classes btn-consol / btn-del / btn-add, repris du TP4) :
         chaque bouton envoie vers la page correspondante (formulaires HTML, slide XX) -->
    <div id="container_btn">
        <form action="dataJson.php" method="get">
            <button type="submit" class="btn-consol">Console Tableau</button>
        </form>
        <form action="formDelete.php" method="get">
            <button type="submit" class="btn-del">Supprimer</button>
        </form>
        <form action="formAdd.php" method="get">
            <button type="submit" class="btn-add">Ajouter</button>
        </form>
    </div>

                <form action="formDelete.php" method="post">
                    <?php if (!empty($personnes)): /* if the list has people */ ?>
                        <input type="submit" name="ids" value="delete selected" id="delete">
                    <?php else: /* if the list is empty */ ?>
                        <input type="submit" name="ids" value="delete selected" id="delete" disabled>
                    <?php endif; /* end of the list check */ ?>
                </form>
            </div>
        </div>
    </body>
</div>

    <script>
        document.getElementById("onConsole").addEventListener("click", () => {
            fetch("dataJson.php")
                .then(res => res.json())
                .then(data => console.log("data:", data));
        });
    </script>
</body>
</html>