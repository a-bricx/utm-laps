<?php
require 'config.php';
need();
$u = yo();

$p = $pdo->prepare("SELECT p.*,l.codigo,l.marca,l.modelo,l.procesador,l.ram FROM prestamos p JOIN laptops l ON l.id_laptop=p.id_laptop WHERE p.id_estudiante=? AND estado_prestamo='activo' ORDER BY id_prestamo DESC LIMIT 1");
$p->execute([$u['id_estudiante']]);
$p = $p->fetch();

$d = $pdo->query("SELECT * FROM laptops WHERE estado='disponible' LIMIT 2")->fetchAll();

$n = $pdo->query("SELECT COUNT(*) FROM laptops WHERE estado='disponible'")->fetchColumn();

head();
?>
<p class=muted><?=f(date('Y-m-d'))?></p>
<h1>Hola, <?=h($u['nombre'])?> 👋</h1>

<?php if ($p): $dias = max(0, ceil((strtotime($p['fecha_limite_devolucion']) - time()) / 86400)); ?>
    <div class=card>
        <div class=row>
            <small class=muted>PRÉSTAMO ACTUAL</small>
            <span class="b b-prestado">En préstamo</span>
        </div>
        <div class=row>
            <?=tile($p)?>
            <div>
                <b><?=h($p['marca'].' '.$p['modelo'])?></b><br>
                <small class=muted>
                    <?=h($p['procesador'].' · '.$p['ram'])?><br>
                    Devuelve: <?=f($p['fecha_limite_devolucion'])?>
                </small>
            </div>
        </div>
        <p class=warn>Vence en <?=$dias?> día(s). Planea tu devolución.</p>
        <a class=btn href=prestamos.php>Ver mi préstamo</a>
    </div>
<?php else: ?>
    <div class=card>
        <b>Sin préstamo activo</b>
        <p class=muted>Explora los equipos y reserva el que necesites.</p>
        <a class=btn href=equipos.php>Explorar equipos</a>
    </div>
<?php endif; ?>

<div class=row>
    <h2>Equipos disponibles</h2>
    <a href=equipos.php>Ver todos</a>
</div>
<div class=grid>
    <?php foreach ($d as $l): ?>
        <a class="card mini" href="equipo.php?id=<?=$l['id_laptop']?>">
            <?=badge('disponible')?>
            <?=tile($l)?>
            <b><?=h($l['marca'].' '.$l['modelo'])?></b>
        </a>
    <?php endforeach; ?>
</div>

<h2>Accesos rápidos</h2>
<div class=grid>
    <a class=card href=equipos.php>
        <b>Explorar equipos</b><br>
        <small class=muted><?=$n?> disponibles</small>
    </a>
    <a class=card href=prestamos.php>
        <b>Mis préstamos</b><br>
        <small class=muted><?=$p?'1 activo':'Ninguno activo'?></small>
    </a>
</div>
<?php foot('index');