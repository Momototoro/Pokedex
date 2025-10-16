<?php

$types = get_types();
if ($_SERVER["REQUEST_METHOD"] === "GET") {
    $to_change = find_by_id("pokemon", $id);
    if ($to_change["caught"]) {
        $checked = "checked";
    }
    else {
        $checked = "";
    }
    $type_id = $to_change["type_id"];
    $second_type_id = $to_change["second_type_id"];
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
        <input type='text' name='name' placeholder='Pokemon' value='<?= htmlspecialchars($to_change["name"]) ?>'>
    </label><br>
    <label for="type">Typ 1:</label>
    <select id="type" name="type_id" required>
        <?php foreach ($types as $type): ?>
            <option value="<?= htmlspecialchars($type['id']) ?>"
                <?= ($type['id'] == $type_id) ? 'selected' : '' ?>>
                <?= htmlspecialchars(ucfirst($type['name'])) ?>
            </option>
        <?php endforeach; ?>
    </select>

    <br><br>

    <label for="second_type">Typ 2:</label>
    <select id="second_type" name="second_type_id">
        <option value="" <?= empty($second_type_id) ? 'selected' : '' ?>>-- kein zweiter Typ --</option>
        <?php foreach ($types as $type): ?>
            <option value="<?= htmlspecialchars($type['id']) ?>"
                <?= ($type['id'] == $second_type_id) ? 'selected' : '' ?>>
                <?= htmlspecialchars(ucfirst($type['name'])) ?>
            </option>
        <?php endforeach; ?>
    </select>


    <label>Caught:
        <input type='checkbox' name='caught' value='1'>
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
