<?php
function readData($name) {
    return json_decode(file_get_contents("data/$name.json"), true);
}

function writeData($name, $rows) {
    file_put_contents("data/$name.json", json_encode(array_values($rows), JSON_PRETTY_PRINT), LOCK_EX);
}

function findById($rows, $id) {
    foreach ($rows as $row) {
        if ($row["id"] == $id) {
            return $row;
        }
    }
    return null;
}

function nextId($rows) {
    return $rows ? max(array_column($rows, "id")) + 1 : 1;
}
