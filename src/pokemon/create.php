<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

$types = get_types();

if ($_SERVER["REQUEST_METHOD"] === "GET") {
    require_once "../view/pokemon/create.html";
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