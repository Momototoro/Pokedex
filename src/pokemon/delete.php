<?php
delete("pokemon", $id);
header("Location:/pokemon/read/");
exit();