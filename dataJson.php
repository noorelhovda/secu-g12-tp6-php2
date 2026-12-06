<?php
    session_start(); // start/resume the session to access stored data
/*
 * TP 6 - PHP (part 2) : affichage du contenu du tableau en JSON (bouton "Console Tableau")
 * Flux : index.php -> dataJson.php -> (bouton Retour) index.php
 *
 * NB : remplacer chaque "slide XX" par le numéro réel du slide du cours.
 */

    if ($_SERVER["REQUEST_METHOD"] !== "GET") { // if the request is not a GET
        header("Location: index.php"); // redirect to the main page
        exit(); // stop the script after redirecting
    }
// Démarrage de la session pour lire le tableau $persons (slide XX)
session_start();

    header("Content-Type: application/json"); // tell the browser the response is JSON
    echo json_encode($_SESSION['personnes'] ?? [], JSON_PRETTY_PRINT); // output the people list as formatted JSON (empty array if none)
    exit(); // stop the script
?>
// Si la session n'est pas encore initialisée (page ouverte en premier), on passe par index.php
if (!isset($_SESSION["persons"])) {
    header("Location: index.php");
    exit;
}

// Les 3 variables à encoder : $persons, $lignes et $points
$persons = $_SESSION["persons"];
// count() : nombre de lignes (slide XX)
$lignes = count($persons);
// array_column() + array_sum() : total des points (slide XX)
$points = array_sum(array_column($persons, "points"));

// json_encode() transforme un tableau PHP en texte JSON (slide XX).
// Les clés sont "data", "lignes" et "points".
// JSON_UNESCAPED_UNICODE garde les accents ; JSON_PRETTY_PRINT rend le texte lisible.
$json = json_encode(
    ["data" => $persons, "lignes" => $lignes, "points" => $points],
    JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT
);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>dataJson</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="conteneur-form">

    <!-- Affichage du JSON dans la page ; htmlspecialchars() échappe le texte avant de l'afficher (slide XX) -->
    <p class="json"><?php echo htmlspecialchars($json, ENT_QUOTES, "UTF-8"); ?></p>

    <!-- Bouton Retour : envoie vers index.php -->
    <form action="index.php" method="get">
        <button type="submit" class="btn btn-bleu">Retour</button>
    </form>

</div>

</body>
</html>