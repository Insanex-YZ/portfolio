<?php include "db.php";
session_start();

$_SESSION['estado_filtros'] = $_SERVER['QUERY_STRING'];
?>
<!DOCTYPE html>
<html>
<head>
    <title>Depósito 4K</title>
    <link rel="stylesheet" href="styles.css">
</head>

<body>
    <!-- MODAL DENTRO DO BODY --><div id="obsModal" class="modal">    <div class="modal-box">        <h3>Observação</h3>        <div id="obsTexto" class="obs-text"></div>        <button onclick="fecharObs()">Fechar</button>    </div></div>
<header class="topo-4k">
    <div class="topo-left">
        <span class="logo-4k">ELETRÔNICA<b>4K</b></span>
        <span class="sub">Sistema de Depósito</span>
    </div>

    <div class="topo-right">
        <span class="status-online"></span>
        <span>Local</span>
    </div>
</header>

<div class="container">


<form action="saveTV.php" method="POST">
    <input name="marca" placeholder="Marca" required>
    <input name="modelo" placeholder="Modelo" required>

    <div class="pecas-grid">
  <label>
    <input type="checkbox" name="tela">
    <span>Tela</span>
  </label>

  <label>
    <input type="checkbox" name="placa">
    <span>Placa</span>
  </label>

  <label>
    <input type="checkbox" name="fonte">
    <span>Fonte</span>
  </label>

  <label>
    <input type="checkbox" name="tcon">
    <span>T-CON</span>
  </label>

  <label>
    <input type="checkbox" name="leds">
    <span>LEDs</span>
  </label>
</div>

<div class="select-deposito">
  <select name="deposito" required>
    <option value="">Selecione o depósito</option>
    <option value="MANOEL JULIAO">Manoel Julião</option>
    <option value="SOBRAL">Sobral</option>
  </select>
</div>

    <textarea name="obs" placeholder="Observações"></textarea>

    <button>Cadastrar TV</button>
</form>

<hr>

<form method="GET" class="filtros-box">

    <input type="text"
           name="busca"
           placeholder="Buscar..."
           value="<?= $_GET['busca'] ?? '' ?>">

    <select name="marca_filtro">
        <option value="">Todas as marcas</option>
        <option value="SAMSUNG" <?= ($_GET['marca_filtro'] ?? '')=="SAMSUNG"?'selected':'' ?>>Samsung</option>
        <option value="LG" <?= ($_GET['marca_filtro'] ?? '')=="LG"?'selected':'' ?>>LG</option>
        <option value="PHILCO" <?= ($_GET['marca_filtro'] ?? '')=="PHILCO"?'selected':'' ?>>Philco</option>
        <option value="PHILIPS" <?= ($_GET['marca_filtro'] ?? '')=="PHILIPS"?'selected':'' ?>>Philips</option>
        <option value="SONY" <?= ($_GET['marca_filtro'] ?? '')=="SONY"?'selected':'' ?>>Sony</option>
        <option value="SEMP" <?= ($_GET['marca_filtro'] ?? '')=="SEMP"?'selected':'' ?>>SEMP (TCL / Toshiba / AOC)</option>
    </select>

    <select name="peca">
        <option value="">Qualquer peça</option>
        <option value="tela" <?= ($_GET['peca'] ?? '')=="tela"?'selected':'' ?>>Tela boa</option>
        <option value="placa" <?= ($_GET['peca'] ?? '')=="placa"?'selected':'' ?>>Placa principal</option>
        <option value="fonte" <?= ($_GET['peca'] ?? '')=="fonte"?'selected':'' ?>>Fonte</option>
        <option value="tcon" <?= ($_GET['peca'] ?? '')=="tcon"?'selected':'' ?>>T-CON</option>
        <option value="leds" <?= ($_GET['peca'] ?? '')=="leds"?'selected':'' ?>>LEDs</option>
    </select>

    <select name="deposito_filtro">
    <option value="">Todos os depósitos</option>
    <option value="MANOEL JULIAO">Manoel Julião</option>
    <option value="SOBRAL">Sobral</option>
</select>

    <button>Pesquisar</button>
</form>

<h2>TVs no Depósito</h2>

<table>
<tr>
    <th>ID</th><th>Marca</th><th>Modelo</th><th>Tela</th><th>Principal</th><th>Fonte</th><th>Tcon</th><th>LEDs</th><th>Depósito</th><th>Obs</th><th>Data</th><th>Ações</th>

</tr>

<?php
$where = [];

if(!empty($_GET['busca'])){
    $b = $_GET['busca'];
    $where[] = "(marca LIKE '%$b%' OR modelo LIKE '%$b%' OR observacoes LIKE '%$b%')";
}

if(!empty($_GET['marca_filtro'])){
    $m = $_GET['marca_filtro'];
    if($m == "SEMP"){
        $where[] = "(marca='TCL' OR marca='TOSHIBA' OR marca='AOC')";
    }else{
        $where[] = "marca='$m'";
    }
}

if(!empty($_GET['peca'])){
    $p = $_GET['peca'];
    $mapa = [
        "tela"=>"tela_boaa",
        "placa"=>"placa_principal",
        "fonte"=>"fonte",
        "tcon"=>"tcon",
        "leds"=>"leds"
    ];
    $campo = $mapa[$p];
    $where[] = "$campo = 1";
}

if(!empty($_GET['deposito_filtro'])){
    $d = $_GET['deposito_filtro'];
    $where[] = "deposito='$d'";
}

$sql = "SELECT * FROM tvs";
if(count($where)){
    $sql .= " WHERE " . implode(" AND ", $where);
}

$sql .= " ORDER BY id DESC";

$result = $conn->query($sql);

while($tv = $result->fetch_assoc()):
?>

<tr>
<td><?= $tv['id'] ?></td>
<td><?= $tv['marca'] ?></td>
<td><?= $tv['modelo'] ?></td>
<td class="<?= $tv['tela_boaa']?'ok':'no' ?>"><?= $tv['tela_boaa']?'✔':'✖' ?></td>
<td class="<?= $tv['placa_principal']?'ok':'no' ?>"><?= $tv['placa_principal']?'✔':'✖' ?></td>
<td class="<?= $tv['fonte']?'ok':'no' ?>"><?= $tv['fonte']?'✔':'✖' ?></td>
<td class="<?= $tv['tcon']?'ok':'no' ?>"><?= $tv['tcon']?'✔':'✖' ?></td>
<td class="<?= $tv['leds']?'ok':'no' ?>"><?= $tv['leds']?'✔':'✖' ?></td>
<td><?= $tv['deposito'] ?></td>

<td>
<?php if($tv['observacoes']): ?>
    <button class="mini-btn" onclick="abrirObs('<?= htmlspecialchars(addslashes($tv['observacoes'])) ?>')">Ver</button>
<?php else: ?>
    —
<?php endif; ?>
</td>

<td><?= $tv['data_entrada'] ?></td>

<td>
    <a href="editTV.php?id=<?= $tv['id'] ?>" class="mini-btn">Editar</a>
    <button class="danger-btn" onclick="confirmarExclusao(<?= $tv['id'] ?>)">Excluir</button>
</td>


</tr>
<?php endwhile; ?>
</table>
</div>

</body>

<script>

function abrirObs(texto){
    document.getElementById("obsTexto").innerHTML = texto.replace(/\n/g,"<br>");
    document.getElementById("obsModal").style.display = "flex";
}
function fecharObs(){
    document.getElementById("obsModal").style.display = "none";
}
function confirmarExclusao(id){
    if(confirm("Tem certeza que deseja excluir esta TV do depósito?")){
        window.location = "deleteTV.php?id=" + id;
    }
}
</script>

</html>
