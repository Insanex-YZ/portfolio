<?php
include "db.php";

$id = $_GET['id'];
$tv = $conn->query("SELECT * FROM tvs WHERE id = $id")->fetch_assoc();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Editar TV</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>

<header class="topo-4k">
    <div class="topo-left">
        <span class="logo-4k">ELETRÔNICA <b>4K</b></span>
        <span class="sub">Editar TV</span>
    </div>
</header>

<div class="container card">

<form action="updateTV.php" method="POST">
    <input type="hidden" name="id" value="<?= $tv['id'] ?>">

    <input name="marca" value="<?= $tv['marca'] ?>" required>
    <input name="modelo" value="<?= $tv['modelo'] ?>" required>
    <div class="select-deposito">
    <select name="deposito" required>
        <option value="">Selecione o depósito</option>
        <option value="MANOEL JULIAO" <?= $tv['deposito']=="MANOEL JULIAO"?'selected':'' ?>>
        Manoel Julião
        </option>
        <option value="SOBRAL" <?= $tv['deposito']=="SOBRAL"?'selected':'' ?>>
        Sobral
        </option>
    </select>
</div>

    <div class="check-group">
        <label><input type="checkbox" name="tela" <?= $tv['tela_boaa']?'checked':'' ?>> Tela boa</label>
        <label><input type="checkbox" name="placa" <?= $tv['placa_principal']?'checked':'' ?>> Placa principal</label>
        <label><input type="checkbox" name="fonte" <?= $tv['fonte']?'checked':'' ?>> Fonte</label>
        <label><input type="checkbox" name="tcon" <?= $tv['tcon']?'checked':'' ?>> T-CON</label>
        <label><input type="checkbox" name="leds" <?= $tv['leds']?'checked':'' ?>> LEDs</label>
    </div>

    <textarea name="obs"><?= $tv['observacoes'] ?></textarea>

    <button>Salvar Alterações</button>
</form>

</div>
</body>
</html>
