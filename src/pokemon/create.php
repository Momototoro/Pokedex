<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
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
        <select id="type" name="type" required>
            <option value="Normal">Normal</option>
            <option value="Fighting">Fighting</option>
            <option value="Flying">Flying</option>
            <option value="Poison">Poison</option>
            <option value="Ground">Ground</option>
            <option value="Rock">Rock</option>
            <option value="Bug">Bug</option>
            <option value="Ghost">Ghost</option>
            <option value="Steel">Steel</option>
            <option value="Fire">Fire</option>
            <option value="Water">Water</option>
            <option value="Grass">Grass</option>
            <option value="Electric">Electric</option>
            <option value="Psychic">Psychic</option>
            <option value="Ice">Ice</option>
            <option value="Dragon">Dragon</option>
            <option value="Dark">Dark</option>
            <option value="Fairy">Fairy</option>
        </select>

        <br><br>

        <label for="second_type">Typ 2:</label>
        <select id="second_type" name="second_type">
            <option value="">-- kein zweiter Typ --</option>
            <option value="Normal">Normal</option>
            <option value="Fighting">Fighting</option>
            <option value="Flying">Flying</option>
            <option value="Poison">Poison</option>
            <option value="Ground">Ground</option>
            <option value="Rock">Rock</option>
            <option value="Bug">Bug</option>
            <option value="Ghost">Ghost</option>
            <option value="Steel">Steel</option>
            <option value="Fire">Fire</option>
            <option value="Water">Water</option>
            <option value="Grass">Grass</option>
            <option value="Electric">Electric</option>
            <option value="Psychic">Psychic</option>
            <option value="Ice">Ice</option>
            <option value="Dragon">Dragon</option>
            <option value="Dark">Dark</option>
            <option value="Fairy">Fairy</option>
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
    $last_id = insert("pokemon", $_POST);
    header("Location:/pokemon/detail/$last_id");
    exit();
}
?>