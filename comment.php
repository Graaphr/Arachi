<?php
$id = $_POST['id'];

$data = json_decode(file_get_contents("data.json"), true);

foreach ($data as &$art) {
    if ($art['id'] == $id) {
        $art['comments'][] = [
            "user" => $_POST['user'],
            "text" => $_POST['text']
        ];
    }
}

file_put_contents("data.json", json_encode($data, JSON_PRETTY_PRINT));

header("Location: creations.php");