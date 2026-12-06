<?php
require 'config.php';
need();

$s = $pdo->prepare("SELECT * FROM laptops WHERE id_laptop=?");
$s->execute([(int)($_GET['id'] ?? 0)]);
$l = $s->fetch();

if (!$l) {
    die('Equipo no encontrado');
}

head();
?>
<div class=row>
    <a class=back href=equipos.php>←</a>
    <h1>Detalle del equipo</h1>
</div>

<div class="card hero"><?=tile($l)?></div>
<?=badge($l['estado'])?> <small class=muted>Código <?=h($l['codigo'])?></small>

<h1><?=h($l['marca'].' '.$l['modelo'])?></h1>
<p class=muted>Pantalla de <?=$l['pulgadas']?> pulgadas · <?=h($l['numero_serie'])?></p>

<div class=card>
    <b>Características</b>
    <div class=grid>
        <div class=spec>
            <small class=muted>Procesador</small><br>
            <b><?=h($l['procesador'])?></b>
        </div>
        <div class=spec>
            <small class=muted>Memoria</small><br>
            <b><?=h($l['ram'])?></b>
        </div>
        <div class=spec>
            <small class=muted>Almacenamiento</small><br>
            <b><?=h($l['almacenamiento'])?></b>
        </div>
        <div class=spec>
            <small class=muted>Sistema</small><br>
            <b><?=h($l['sistema'])?></b>
        </div>
    </div>
</div>
<?php
if ($l['observaciones']) {
    echo '<p class=muted>' . h($l['observaciones']) . '</p>';
}

if ($l['estado'] == 'disponible') {
    echo '<a class=btn href="reservar.php?id=' . $l['id_laptop'] . '">Reservar equipo</a>';
} else {
    echo '<p class=warn>Este equipo no está disponible por ahora.</p>';
}

foot('equipos');