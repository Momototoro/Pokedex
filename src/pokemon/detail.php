<?php

$pokemon = find_by_id('pokemon', (int) $id);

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
    <li>Type: <?= htmlspecialchars($pokemon['type']) ?></li>
    <li>Second type: <?= htmlspecialchars($pokemon['type2']) ?></li>
</ul>
<a href="/pokemon/delete/<?= $pokemon['id'] ?>">Delete</a>
<br>
<a href="/pokemon/update/<?= $pokemon['id'] ?>">Update</a>
<br><br>
<a href="/pokemon/read">Zurück zur Übersicht</a>

</body>
</html>