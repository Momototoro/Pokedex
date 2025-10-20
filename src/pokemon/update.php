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
    require_once "../view/pokemon/update.php";
}
elseif ($_SERVER["REQUEST_METHOD"] === "POST") {
    update("pokemon", $_POST);
    header("Location: /pokemon/detail/$_POST[id]");
}
