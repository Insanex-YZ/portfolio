<?php
include "db.php";

$id = $_POST['id'];
$marca = $_POST['marca'];
$modelo = $_POST['modelo'];
$tela = isset($_POST['tela']) ? 1 : 0;
$placa = isset($_POST['placa']) ? 1 : 0;
$fonte = isset($_POST['fonte']) ? 1 : 0;
$tcon = isset($_POST['tcon']) ? 1 : 0;
$leds = isset($_POST['leds']) ? 1 : 0;
$deposito = $_POST['deposito'];
$obs = $_POST['obs'];

$conn->query("UPDATE tvs SET 
marca='$marca',
modelo='$modelo',
tela_boaa='$tela',
placa_principal='$placa',
fonte='$fonte',
tcon='$tcon',
leds='$leds',
deposito = '$deposito',
observacoes='$obs'
WHERE id = $id");

session_start();
$qs = $_SESSION['estado_filtros'] ?? '';
header("Location: index.php?$qs");