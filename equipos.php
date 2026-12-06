<?php
require 'config.php';
need();

$e = $_GET['e'] ?? '';
$q = trim($_GET['q'] ?? '');

$s = $pdo->prepare("SELECT * FROM laptops WHERE (?='' OR estado=?) AND CONCAT(marca,' ',modelo) LIKE ? ORDER BY codigo");
$s->execute([$e, $e, "%$q%"]);
$L = $s->fetchAll();

$c = $pdo->query("SELECT estado,COUNT(*) n FROM laptops GROUP BY estado")->fetchAll(PDO::FETCH_KEY_PAIR);

head();
?>
<h1>Equipos</h1>
<p class=muted>Encuentra el equipo que necesitas</p>

<form>
    <input name=q value="<?=h($q)?>" placeholder="Buscar por equipo o modelo">
    <input type=hidden name=e value="<?=h($e)?>">
</form>

<div class=chips>
    <a class="<?=$e?'':'on'?>" href=equipos.php>Todos</a>
    <?php
    foreach (['disponible' => 'Disponible', 'prestado' => 'En préstamo', 'mantenimiento' => 'Mantenimiento'] as $k => $v) {
        echo '<a class="' . ($e == $k ? 'on' : '') . '" href="?e=' . $k . '">' . $v . ' ' . ($c[$k] ?? 0) . '</a>';
    }
    ?>
</div>

<h2><?=count($L)?> equipos</h2>
<?php foreach ($L as $l): ?>
    <a class="card row" href="equipo.php?id=<?=$l['id_laptop']?>">
        <?=tile($l)?>
        <div style="flex:1">
            <?=badge($l['estado'])?><br>
            <b><?=h($l['marca'].' '.$l['modelo'])?></b><br>
            <small class=muted><?=h($l['procesador'].' · '.$l['ram'].' · '.$l['almacenamiento'])?></small>
        </div>
    </a>
<?php endforeach; ?>
<?php foot('equipos');