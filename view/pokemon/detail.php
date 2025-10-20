<!doctype html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <link rel='stylesheet' href='http://www.pokedex.moritz.web.bbq/assets/css/mystyle.css'>
    <link rel="shortcut icon" href="http://www.pokedex.moritz.web.bbq/assets/images/favicon.ico" type="image/x-icon">
    <title>Pokemon Details</title>
</head>
<body>
<header class="site-header">
    <div class="logo-container">
        <div class="pokeball"></div>
        <a href="http://www.pokedex.moritz.web.bbq/" rel="noopener"> <h1>Pokédex</h1> <a/>
    </div>
</header>
<div class='table-container'>
    <h1>Details zum Pokemon: <?= htmlspecialchars($pokemon['name']) ?></h1>

    <img src="<?= htmlspecialchars($imgSrc) ?>" alt="Pokémon <?= htmlspecialchars($id) ?>" class="pokemon-img" loading="lazy">

    <ul>
        <li>ID: <?= htmlspecialchars($pokemon['id']) ?></li>
        <li>Name: <?= htmlspecialchars($pokemon['name']) ?></li>
        <li>Caught: <?= $pokemon['caught'] ? 'Yes' : 'No' ?></li>
        <li>Type: <?= htmlspecialchars($type["name"]) ?></li>
        <li>Second type:
            <?php
            if (!empty($pokemon['second_type_id']) && $second_type !== false) {
                echo '<a href="/type/' . htmlspecialchars($pokemon['second_type_id']) . '">' . htmlspecialchars($second_type['name']) . '</a>';
            } else {
                echo '';
            }
            ?>
        </li>
    </ul>
    <a href="/pokemon/delete/<?= $pokemon['id'] ?>">Delete</a>
    <br>
    <a href="/pokemon/update/<?= $pokemon['id'] ?>">Update</a>
    <br><br>
    <a href="/pokemon/read">Zurück zur Übersicht</a>
</div>
</body>
</html>