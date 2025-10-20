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
    $string = "<div class='table-container'>";
    $string .= "<table>";
    $string .= "<tr>";
    $string .= "<th>Bild</th>";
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

        $imgSrc = "https://raw.githubusercontent.com/PokeAPI/sprites/master/sprites/pokemon/$id.png";
        $string .= "<td><img src='$imgSrc' alt='Pokémon $id' class='pokemon-img' loading='lazy'></td>";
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
    $string .= "</div>";
    return $string;
}
$array = find_all('pokemon');
$array = find_all('pokemon');
if ($array == false) {
    echo "Datenbankfehler oder keine Daten gefunden.";
} elseif (empty($array)) {
    echo "Keine Einträge in der Tabelle.";
}
require_once "../view/pokemon/read.php";
?>



