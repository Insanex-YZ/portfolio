<?php
include "db.php";

$marca = $_POST['marca'];
$modelo = $_POST['modelo'];
$tela = isset($_POST['tela']) ? 1 : 0;
$placa = isset($_POST['placa']) ? 1 : 0;
$fonte = isset($_POST['fonte']) ? 1 : 0;
$tcon = isset($_POST['tcon']) ? 1 : 0;
$leds = isset($_POST['leds']) ? 1 : 0;
$deposito = $_POST['deposito'];
$obs = $_POST['obs'];

$conn->query("INSERT INTO tvs 
(marca, modelo, tela_boaa, placa_principal, fonte, tcon, leds, deposito, observacoes)
VALUES ('$marca','$modelo','$tela','$placa','$fonte','$tcon','$leds','$deposito','$obs')");

session_start();
$qs = $_SESSION['estado_filtros'] ?? '';
header("Location: index.php?$qs");

