<?php
function dbcon(string $host = DB_HOST, string $dbname = DB_NAME, $dbuser = DB_USER, $dbpass =DB_PASS): PDO {
    return new PDO("mysql:host=$host;dbname=$dbname", $dbuser, $dbpass);
}

function find_all(string $tablename): array {
    $conn = dbcon();
    $sql = "SELECT * FROM $tablename";
    $stmt = $conn->prepare($sql);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}
function find_by_id(string $tablename, int $id): array {
    $conn = dbcon();
    $sql = "SELECT * FROM $tablename WHERE id= :id";
    $stmt = $conn->prepare($sql);
    $stmt->bindParam(":id", $id, PDO::PARAM_INT);
    $stmt->execute();
    return $stmt->fetch(PDO::FETCH_ASSOC);
}
function delete(string $tablename, int $id): void {
    $conn = dbcon();
    $sql = "DELETE FROM $tablename WHERE id= :id";
    $stmt = $conn->prepare($sql);
    $stmt->bindParam(":id", $id);
    $stmt->execute();
}
function insert(string $tablename, array $data): int
{
    $conn = dbcon();
    $column = get_column($tablename, $conn);

    $columns_wo_id = array_filter($column, fn($col) => $col !== 'id');

    $c_string = implode(", ", $columns_wo_id);
    $b_string = ":" . implode(", :", $columns_wo_id);

    $sql = "INSERT INTO $tablename ($c_string) VALUES ($b_string)";

    $array_diff = array_diff($columns_wo_id, array_keys($data));
    foreach ($array_diff as $missing) {
        $data[$missing] = 0;
    }
    var_dump($sql);
    var_dump($data);

    $stmt = $conn->prepare($sql);
    $stmt->execute($data);

    return (int)$conn->lastInsertId();
}

function update(string $tablename, array $data, int $id): bool {
    $conn = dbcon();
    $update_string = "";
    $column = get_column($tablename, $conn);
    foreach ($column as $item) {
        $update_string .= ", $item = :$item";
    }
    $update_string = str_replace(', id = :id,', '', $update_string);
    $sql = "UPDATE $tablename SET $update_string WHERE id = :id";
    $stmt = $conn->prepare($sql);
    change_data($column, $conn);
    return $stmt->execute($data);
}

function get_column(string $tablename, PDO $conn): array {
    $stmt = $conn->prepare("DESCRIBE $tablename");
    $stmt->execute();
    $column = $stmt->fetchAll(PDO::FETCH_COLUMN);
    return $column;
}
function change_data(array $column, array &$data):void {
    $array_diff = array_diff($column,array_keys($data));
    foreach ($array_diff as $missing){
        if ($missing === 'id'){
            continue;
        }
        $data[$missing]= 0;
    }
}
function get_types() {
    $conn = dbcon();
// 1) Typen aus Datenbank laden
    $types = [];
    $stmt = $conn->query("SELECT id, name FROM types ORDER BY name");
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $types[] = $row; // Array [ ['id'=>1, 'name'=>'bug'], ... ]
    }
    return $types;
    var_dump();

}