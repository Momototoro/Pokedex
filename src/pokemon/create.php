<?php
if ($_SERVER["REQUEST_METHOD"] == "GET") {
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
    <label>Caught:
        <input type='checkbox' name='caught' value='0'>
    </label><br>
    <label>Normal
        <input type='radio' name='type' value='Normal' checked>
    </label><br>
    <label>Fighting
        <input type='radio' name='type' value='Fighting'>
    </label><br>
    <label>Flying
        <input type='radio' name='type' value='Flying'>
    </label><br>
    <label>Poison
        <input type='radio' name='type' value='Poison'>
    </label><br>
    <label>Ground
        <input type='radio' name='type' value='Ground'>
    </label><br>
    <label>Rock
        <input type='radio' name='type' value='Rock'>
    </label><br>
    <label>Bug
        <input type='radio' name='type' value='Bug'>
    </label><br>
    <label>Ghost
        <input type='radio' name='type' value='Ghost'>
    </label><br>
    <label>Steel
        <input type='radio' name='type' value='Steel'>
    </label><br>
    <label>Fire
        <input type='radio' name='type' value='Fire'>
    </label><br>
    <label>Water
        <input type='radio' name='type' value='Water'>
    </label><br>
    <label>Grass
        <input type='radio' name='type' value='Grass'>
    </label><br>
    <label>Electric
        <input type='radio' name='type' value='Electric'>
    </label><br>
    <label>Psychic
        <input type='radio' name='type' value='Psychic'>
    </label><br>
    <label>Ice
        <input type='radio' name='type' value='Ice'>
    </label><br>
    <label>Dragon
        <input type='radio' name='type' value='Dragon'>
    </label><br>
    <label>Dark
        <input type='radio' name='type' value='Dark'>
    </label><br>
    <label>Fairy
        <input type='radio' name='type' value='Fairy'>
    </label><br><br><br>
    <label>Normal
        <input type='radio' name='type2' value='Normal' checked>
    </label><br>
    <label>Fighting
        <input type='radio' name='type2' value='Fighting'>
    </label><br>
    <label>Flying
        <input type='radio' name='type2' value='Flying'>
    </label><br>
    <label>Poison
        <input type='radio' name='type2' value='Poison'>
    </label><br>
    <label>Ground
        <input type='radio' name='type2' value='Ground'>
    </label><br>
    <label>Rock
        <input type='radio' name='type2' value='Rock'>
    </label><br>
    <label>Bug
        <input type='radio' name='type2' value='Bug'>
    </label><br>
    <label>Ghost
        <input type='radio' name='type2' value='Ghost'>
    </label><br>
    <label>Steel
        <input type='radio' name='type2' value='Steel'>
    </label><br>
    <label>Fire
        <input type='radio' name='type2' value='Fire'>
    </label><br>
    <label>Water
        <input type='radio' name='type2' value='Water'>
    </label><br>
    <label>Grass
        <input type='radio' name='type2' value='Grass'>
    </label><br>
    <label>Electric
        <input type='radio' name='type2' value='Electric'>
    </label><br>
    <label>Psychic
        <input type='radio' name='type2' value='Psychic'>
    </label><br>
    <label>Ice
        <input type='radio' name='type2' value='Ice'>
    </label><br>
    <label>Dragon
        <input type='radio' name='type2' value='Dragon'>
    </label><br>
    <label>Dark
        <input type='radio' name='type2' value='Dark'>
    </label><br>
    <label>Fairy
        <input type='radio' name='type2' value='Fairy'>
    </label><br>
    <input type='submit'>
</form>
</body>
</html>
<?php
}
elseif ($_SERVER["REQUEST_METHOD"] == "POST") {
    $last_id = insert("pokedex", $_POST);
    header("Location: " . DOMAIN . "/pokemon/detail/$last_id");
    exit();
}
?>