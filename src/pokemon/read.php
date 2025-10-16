<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

function createTable(array $data, array|false $ueberschrifeten = false, string $farbe_1 = 'F5D2D2', string $farbe_2 = 'BDE3C3'): string {
    $types_list = get_types();
    $types = [];
    foreach ($types_list as $type) {
        $types[$type["id"]] =ucfirst($type["name"]);
    }
    $string = "<table>";
    $string .= "<tr>";
    foreach ($data[0] as $key => $value) {
        $string .= "<th>";
        $string .= "$key";
        $string .= "</th>";
    }
    $string .= "</tr>";


    foreach ($data as $index => $user) {
        if ($index % 2 == 0) {
            $color = $farbe_1;
        } else {
            $color = $farbe_2;
        }
        $id = $user['id'];
        $string .= "<tr style='cursor: pointer;' onclick=\"window.location='/pokemon/detail/$id'\">";
        foreach ($user as $key => $item) {
            $string .= "<td>";
            if ($key === 'caught') {
                if ($item === 0) {
                    $string .= '&#10060';
                } else {
                    $string .= '✔️';
                }
            }
            elseif ($key === "type_id" || $key === "second_type_id") {
                if (empty($item)) {
                    $string .= '';
                }
                else {
                    $string .= htmlspecialchars($types[$item] ?? 'Unbekannt');
                }
            }
            else{
                $string .= htmlspecialchars((string)$item);
            }
            $string .= "</td>";
        }
        $string .= "</tr>";
    }
    $string .= "</table>";
    return $string;
}
$array = find_all('pokemon');
$array = find_all('pokemon');
if ($array == false) {
    echo "Datenbankfehler oder keine Daten gefunden.";
} elseif (empty($array)) {
    echo "Keine Einträge in der Tabelle.";
}

?>


<!doctype html>
<html lang='en'>
<head>
    <meta charset='UTF-8'>
    <meta name='viewport'
          content='width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0'>
    <meta http-equiv='X-UA-Compatible' content='ie=edge'>
    <link rel='stylesheet' href='http://www.pokedex.moritz.web.bbq/assets/css/mystyle.css'>
    <title>Document</title>
</head>
<body>
<?= createTable($array) ?>
<br>
<a href="http://www.pokedex.moritz.web.bbq/">Zurück zur Übersicht</a>
</body>
</html>
