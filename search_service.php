<?php
require_once 'includes/db.php';
require_once 'classes/Service.php';

$service = new Service($pdo);

$q = $_GET["q"] ?? '';

$output = "";

if ($q !== "") {
    $results = $service->search($q);

    while ($row = $results->fetch(PDO::FETCH_ASSOC)) {
        if ($output === "") {
            $output = htmlspecialchars($row["title"]);
        } else {
            $output .= ", " . htmlspecialchars($row["title"]);
        }
    }
}

echo $output === "" ? "no suggestion" : $output;
