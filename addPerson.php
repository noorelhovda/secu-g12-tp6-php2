<?php
    session_start(); // start/resume the session to store data
/*
 * TP 6 - PHP (part 2) : traitement de l'ajout d'une personne
 * Reçoit les données de formAdd.php, les valide côté serveur, puis redirige.
 *
 * NB : remplacer chaque "slide XX" par le numéro réel du slide du cours.
 */

    // Direct visit (POST) -> go to the form
    if ($_SERVER["REQUEST_METHOD"] !== "POST") { // if the page was not opened by a POST form
        header("Location: formAdd.php"); // send the user to the add form
        exit(); // stop the script after redirecting
// Démarrage de la session pour accéder à $_SESSION["persons"] (slide XX)
session_start();

// Fonction utilisateur (slide XX) : lit un champ de $_POST et renvoie le texte nettoyé.
// is_string() : si le champ n'est pas un texte (ex. nom[]=x envoyé par un attaquant), on renvoie "".
function lireChamp($cle)
{
    // Superglobale $_POST (slide XX) ; isset() teste l'existence de la clé (slide XX)
    if (isset($_POST[$cle]) && is_string($_POST[$cle])) {
        // trim() : supprime les espaces au début et à la fin (slide XX)
        return trim($_POST[$cle]);
}
    return "";
}

// Cette page ne traite que les envois de formulaire (méthode POST).
// Si on y arrive autrement (ex. en tapant l'adresse), on retourne à index.php.
// $_SERVER["REQUEST_METHOD"] : méthode HTTP de la requête (slide XX)
if ($_SERVER["REQUEST_METHOD"] !== "POST" || !isset($_SESSION["persons"])) {
    // header("Location: ...") : redirection vers une autre page (slide XX) ; exit arrête le script
    header("Location: index.php");
    exit;
}

// Récupération des champs du formulaire (name="nom", name="prenom", name="points")
$nom = lireChamp("nom");
$prenom = lireChamp("prenom");
$pointsSaisis = lireChamp("points");

// Validation côté serveur (obligatoire, car la validation HTML peut être contournée) :
// filter_var() avec FILTER_VALIDATE_INT : renvoie l'entier si valide (entre 0 et 1 000 000), sinon false (slide XX)
$points = filter_var($pointsSaisis, FILTER_VALIDATE_INT, ["options" => ["min_range" => 0, "max_range" => 1000000]]);

$erreur = "";

    $nom = trim($_POST['nom'] ?? ''); // get the last name and remove surrounding spaces
    $prenom = trim($_POST['prenom'] ?? ''); // get the first name and remove surrounding spaces
    $points = filter_var($_POST['points'] ?? '', FILTER_VALIDATE_INT); // validate points as an integer (false if invalid)
// Conditions if / elseif (slide XX) ; mb_strlen() : longueur d'un texte, accents compris (slide XX)
if ($nom === "" || $prenom === "") {
    $erreur = "Le nom et le prénom sont obligatoires.";
} elseif (mb_strlen($nom) > 50 || mb_strlen($prenom) > 50) {
    $erreur = "Le nom et le prénom ne doivent pas dépasser 50 caractères.";
} elseif ($points === false) {
    $erreur = "Les points doivent être un nombre entier positif.";
}

    $_SESSION['personnes'] ??= []; // create the people list if it doesn't exist yet
    $_SESSION['next_id']   ??= 1; // start the id counter at 1 if not set
// En cas d'erreur : on mémorise le message dans la session et on retourne au formulaire
if ($erreur !== "") {
    $_SESSION["erreur"] = $erreur;
    header("Location: formAdd.php");
    exit;
}

    $_SESSION['personnes'][] = [ // append a new person to the list
        'id'     => $_SESSION['next_id']++, // give the current id, then increment the counter
        'nom'    => $nom, // last name
        'prenom' => $prenom, // first name
        'points' => $points, // points (integer)
    ];
// Ajout de la personne à la fin du tableau (syntaxe [] : ajout d'un élément, slide XX)
$_SESSION["persons"][] = ["nom" => $nom, "prenom" => $prenom, "points" => $points];

    header("Location: index.php"); // go to the main table page
    exit(); // stop the script
?>
// Redirection vers la page principale : header('Location: index.php')
header("Location: index.php");
exit;