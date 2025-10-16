<?php
require_once "../config/loader.php";

$request = explode('/', $_SERVER['REQUEST_URI']);

$table = $request[1] ?? null;
$method = $request[2] ?? null;
$id = $request[3] ?? null;

if ($table === "") {
    require_once "../view/index.php";
}
elseif ($table === "pokemon" and $method === "create") {
    require_once "../src/pokemon/create.php";
}
elseif ($table === "pokemon" and $method === "delete") {
    require_once "../src/pokemon/delete.php";
}
elseif ($table === "pokemon" and $method === "update") {
    require_once "../src/pokemon/update.php";
}
elseif ($table === "pokemon" and $method === "read") {
    require_once "../src/pokemon/read.php";
}
elseif ($table === "pokemon" and $method === "detail") {
    require_once "../src/pokemon/detail.php";
}
else {
    require_once "../view/404.html";
}