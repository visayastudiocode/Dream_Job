<?php
include 'DB_config.php';

$id = $_GET['id'];

$stmt = $conn->prepare("DELETE FROM software_engineers WHERE id = :id");
$stmt->execute([':id' => $id]);

header("Location: index.php?msg=deleted");
?>