<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

$pokemon = find_by_id('pokemon', (int) $id);
$type = find_by_id("types", $pokemon["type_id"]);
$second_type = null;
if (!empty($pokemon['second_type_id'])) {
    $second_type = find_by_id('types', $pokemon['second_type_id']);
}
$imgSrc = "https://raw.githubusercontent.com/PokeAPI/sprites/master/sprites/pokemon/$id.png";

require_once "../view/pokemon/detail.php";
?>

