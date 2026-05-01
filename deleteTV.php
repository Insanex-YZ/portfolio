<?php
include "db.php";

$id = $_GET['id'];

$conn->query("DELETE FROM tvs WHERE id = $id");

session_start();
$qs = $_SESSION['estado_filtros'] ?? '';
header("Location: index.php?$qs");

