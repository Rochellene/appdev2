<?php
$conn = new mysqli("localhost", "root", "", "appdev2");

$id = $_GET['id'];

$conn->query("DELETE FROM items WHERE id=$id");

echo "Deleted successfully";
?>