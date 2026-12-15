<?php
// Étape 7 : POST save-team.php (le formulaire « Enregistrer l'équipe ») enregistre l'équipe, puis redirige.
// Niveaux : ★ facile, ★★ moyen. Fais les TODO dans l'ordre de leurs numéros (les TODO 3 et 4 sont dans my-teams.php).

require __DIR__ . '/src/db.php';
require __DIR__ . '/src/team.php';

session_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.html');
    exit;
}

$team = getTeam();

// Lire le nom de l'équipe, sans les espaces autour.
$name = trim($_POST['name'] ?? '');

// Nom vide, nom trop long (plus de 40 caractères) ou équipe vide : refus, retour à la liste avec une erreur.
if ($name === '' || mb_strlen($name) > 40 || count($team) === 0) {
    header('Location: my-teams.php?error=1');
    exit;
}

$db = getDb();

// Enregistrer l'équipe (requête préparée : le nom vient de l'utilisateur).
$statement = $db->prepare('INSERT INTO team (name) VALUES (:name)');
$statement->execute(['name' => $name]);
// L'id que la base vient de donner à la nouvelle équipe.
$teamId = (int) $db->lastInsertId();

// Enregistrer chaque membre, avec sa position (1, 2, 3…).
$statement = $db->prepare('INSERT INTO team_member (team_id, pokemon_id, position) VALUES (:team_id, :pokemon_id, :position)');
foreach ($team as $index => $pokemonId) {
    $statement->execute([
        'team_id' => $teamId,
        'pokemon_id' => $pokemonId,
        'position' => $index + 1,
    ]);
}

//Retour à la liste, avec le message « Équipe enregistrée ! ».
header('Location: my-teams.php?saved=' . $teamId);
exit;
