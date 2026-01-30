<?php
session_start();

// get the ID from the query-string_______________________________________________________________________________________________
$id = isset($_GET['id']) ? $_GET['id'] : null;

if ($id !== null && isset($_SESSION['cart'])) {

    // filter out the item with that ID
    $_SESSION['cart'] = array_filter(
        $_SESSION['cart'],
        function ($item) use ($id) {
            return $item['id'] != $id;
        }
    );
}

// go back to services page (you could append a flag to re-open the modal)
header("Location: services.php");
exit;
