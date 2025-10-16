<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

$pokemon = find_by_id('pokemon', (int) $id);
$type = find_by_id("types", $pokemon["type_id"]);
$second_type = find_by_id("types", $pokemon["second_type_id"]);

?>

<!doctype html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <link rel='stylesheet' href='http://www.pokedex.moritz.web.bbq/assets/css/mystyle.css'>
    <title>Pokemon Details</title>
</head>
<body>
<h1>Details zum Department: <?= htmlspecialchars($pokemon['name']) ?></h1>

<ul>
    <li>ID: <?= htmlspecialchars($pokemon['id']) ?></li>
    <li>Name: <?= htmlspecialchars($pokemon['name']) ?></li>
    <li>Caught?: <?= $pokemon['caught'] ? 'Yes' : 'No' ?></li>
    <li>Type: <?= htmlspecialchars($type["name"]) ?></li>
    <li>Second type: <?= htmlspecialchars($second_type["name"]) ?></li>
</ul>
<a href="/pokemon/delete/<?= $pokemon['id'] ?>">Delete</a>
<br>
<a href="/pokemon/update/<?= $pokemon['id'] ?>">Update</a>
<br><br>
<a href="/pokemon/read">Zurück zur Übersicht</a>

</body>
</html>