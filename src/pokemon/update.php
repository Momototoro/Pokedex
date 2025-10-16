<?php
if ($_SERVER["REQUEST_METHOD"] === "GET") {
    $to_change = find_by_id("pokemon", $id);
    if ($to_change["caught"]) {
        $checked = "checked";
    }
    else {
        $checked = "";
    }
    $type = $to_change["type"];
    $second_type = $to_change["second_type"];
    ?>

<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel='stylesheet' href='http://www.pokedex.moritz.web.bbq/assets/css/mystyle.css'>
    <title>Update</title>
</head>
<body>
<form action='' method='POST' >
    <label>Name:
        <input type='text' name='name' placeholder='Pokemon' value='<?php $to_change["name"] ?>'>
    </label><br>
    <!-- Typ 1 -->
    <!-- Typ 1 -->
    <label for="type">Typ 1:</label>
    <select id="type" name="type" required>
        <option value="normal" <?= (strtolower($type) === 'normal') ? 'selected' : '' ?>>Normal</option>
        <option value="fighting" <?= (strtolower($type) === 'fighting') ? 'selected' : '' ?>>Fighting</option>
        <option value="flying" <?= (strtolower($type) === 'flying') ? 'selected' : '' ?>>Flying</option>
        <option value="poison" <?= (strtolower($type) === 'poison') ? 'selected' : '' ?>>Poison</option>
        <option value="ground" <?= (strtolower($type) === 'ground') ? 'selected' : '' ?>>Ground</option>
        <option value="rock" <?= (strtolower($type) === 'rock') ? 'selected' : '' ?>>Rock</option>
        <option value="bug" <?= (strtolower($type) === 'bug') ? 'selected' : '' ?>>Bug</option>
        <option value="ghost" <?= (strtolower($type) === 'ghost') ? 'selected' : '' ?>>Ghost</option>
        <option value="steel" <?= (strtolower($type) === 'steel') ? 'selected' : '' ?>>Steel</option>
        <option value="fire" <?= (strtolower($type) === 'fire') ? 'selected' : '' ?>>Fire</option>
        <option value="water" <?= (strtolower($type) === 'water') ? 'selected' : '' ?>>Water</option>
        <option value="grass" <?= (strtolower($type) === 'grass') ? 'selected' : '' ?>>Grass</option>
        <option value="electric" <?= (strtolower($type) === 'electric') ? 'selected' : '' ?>>Electric</option>
        <option value="psychic" <?= (strtolower($type) === 'psychic') ? 'selected' : '' ?>>Psychic</option>
        <option value="ice" <?= (strtolower($type) === 'ice') ? 'selected' : '' ?>>Ice</option>
        <option value="dragon" <?= (strtolower($type) === 'dragon') ? 'selected' : '' ?>>Dragon</option>
        <option value="dark" <?= (strtolower($type) === 'dark') ? 'selected' : '' ?>>Dark</option>
        <option value="fairy" <?= (strtolower($type) === 'fairy') ? 'selected' : '' ?>>Fairy</option>
    </select>

    <br><br>

    <!-- Typ 2 -->
    <label for="second_type">Typ 2:</label>
    <select id="second_type" name="second_type">
        <option value="" <?= ($second_type === '') ? 'selected' : '' ?>>-- kein zweiter Typ --</option>
        <option value="normal" <?= (strtolower($second_type) === 'normal') ? 'selected' : '' ?>>Normal</option>
        <option value="fighting" <?= (strtolower($second_type) === 'fighting') ? 'selected' : '' ?>>Fighting</option>
        <option value="flying" <?= (strtolower($second_type) === 'flying') ? 'selected' : '' ?>>Flying</option>
        <option value="poison" <?= (strtolower($second_type) === 'poison') ? 'selected' : '' ?>>Poison</option>
        <option value="ground" <?= (strtolower($second_type) === 'ground') ? 'selected' : '' ?>>Ground</option>
        <option value="rock" <?= (strtolower($second_type) === 'rock') ? 'selected' : '' ?>>Rock</option>
        <option value="bug" <?= (strtolower($second_type) === 'bug') ? 'selected' : '' ?>>Bug</option>
        <option value="ghost" <?= (strtolower($second_type) === 'ghost') ? 'selected' : '' ?>>Ghost</option>
        <option value="steel" <?= (strtolower($second_type) === 'steel') ? 'selected' : '' ?>>Steel</option>
        <option value="fire" <?= (strtolower($second_type) === 'fire') ? 'selected' : '' ?>>Fire</option>
        <option value="water" <?= (strtolower($second_type) === 'water') ? 'selected' : '' ?>>Water</option>
        <option value="grass" <?= (strtolower($second_type) === 'grass') ? 'selected' : '' ?>>Grass</option>
        <option value="electric" <?= (strtolower($second_type) === 'electric') ? 'selected' : '' ?>>Electric</option>
        <option value="psychic" <?= (strtolower($second_type) === 'psychic') ? 'selected' : '' ?>>Psychic</option>
        <option value="ice" <?= (strtolower($second_type) === 'ice') ? 'selected' : '' ?>>Ice</option>
        <option value="dragon" <?= (strtolower($second_type) === 'dragon') ? 'selected' : '' ?>>Dragon</option>
        <option value="dark" <?= (strtolower($second_type) === 'dark') ? 'selected' : '' ?>>Dark</option>
        <option value="fairy" <?= (strtolower($second_type) === 'fairy') ? 'selected' : '' ?>>Fairy</option>
    </select>


    <label>Caught:
        <input type='text' name='name' placeholder='Pokemon' value='<?= htmlspecialchars($to_change["name"]) ?>'>
    </label><br>
    <input type='submit'>
</form>
</body>
</html>
<?php
}
elseif ($_SERVER["REQUEST_METHOD"] === "POST") {
    update("pokemon", $_POST);
    header("Location: /pokemon/detail/$_POST[id]");
}
