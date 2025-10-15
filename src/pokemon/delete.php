<?php
remove("pokedex", $id);
header("Location: " . DOMAIN . "/pokemon/read/");
exit();