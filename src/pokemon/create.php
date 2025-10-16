<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

$types = get_types();

if ($_SERVER["REQUEST_METHOD"] === "GET") {
    ?>
    <!doctype html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport"
              content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
        <meta http-equiv="X-UA-Compatible" content="ie=edge">
        <link rel='stylesheet' href='http://www.pokedex.moritz.web.bbq/assets/css/mystyle.css'>
        <title>Create</title>
    </head>
    <body>
    <form action='' method='POST' >
        <label>Name:
            <input type='text' name='name' placeholder='Pokemon' value=''>
        </label><br>
        <label for="type">Typ 1:</label>
        <select id="type" name="type_id" required>
            <?php foreach ($types as $type): ?>
                <option value="<?= htmlspecialchars($type['id']) ?>"><?= htmlspecialchars(ucfirst($type['name'])) ?></option>
            <?php endforeach; ?>
        </select>
        <br><br>
        <label for="second_type">Typ 2:</label>
        <select id="second_type" name="second_type_id">
            <option value="">-- kein zweiter Typ --</option>
            <?php foreach ($types as $type): ?>
                <option value="<?= htmlspecialchars($type['id']) ?>"><?= htmlspecialchars(ucfirst($type['name'])) ?></option>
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
    if (!isset($_POST['caught'])) {
        $_POST['caught'] = 0;
    }
    if (empty($_POST['second_type_id'])) {
        $_POST['second_type_id'] = null;
    }
    $_POST['type_id'] = $_POST['type_id'] ?? null;
    $last_id = insert("pokemon", $_POST);
    header("Location:/pokemon/detail/$last_id");
    exit();
}
?>