<?php
$id = $_POST['id'];
$data = json_decode(file_get_contents("data.json"), true);

foreach ($data as &$art) {
    if ($art['id'] == $id) {
        $art['likes']++;
        $likes = $art['likes'];
    }
}

file_put_contents("data.json", json_encode($data, JSON_PRETTY_PRINT));

echo $likes;