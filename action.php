<?php
include "database/env.php";

$id = $_GET['id'];
$type = $_GET['type'];

if ($type === "complete") {
    $query = "UPDATE all_todo SET is_complete = 1 WHERE id = $id";
    mysqli_query($conn, $query);
}

if ($type === "delete") {
    $query = "DELETE FROM all_todo WHERE id = $id";
    mysqli_query($conn, $query);
}

header("Location: index.php");
?>
