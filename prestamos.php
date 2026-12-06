<?php
require 'config.php';
need();
$uid = yo()['id_estudiante'];

if (($a = $_POST['a'] ?? '') && ($id = (int)$_POST['id'])) {

    if ($a == 'cancelar') {
        $pdo->prepare("UPDATE reservaciones SET estado_reservacion='cancelada' WHERE id_reservacion=? AND id_estudiante=? AND estado_reservacion='pendiente'")->execute([$id, $uid]);
    }

    if ($a == 'entregar') {
        $r = $pdo->prepare("SELECT * FROM reservaciones WHERE id_reservacion=? AND id_estudiante=? AND estado_reservacion='pendiente'");
        $r->execute([$id, $uid]);

        if ($r = $r->fetch()) {
            $pdo->prepare("INSERT INTO prestamos(id_estudiante,id_laptop,id_reservacion,fecha_limite_devolucion) VALUES(?,?,?,?)")->execute([$uid, $r['id_laptop'], $id, $r['fecha_fin_programada']]);
            $pdo->prepare("UPDATE reservaciones SET estado_reservacion='activa' WHERE id_reservacion=?")->execute([$id]);
            $pdo->prepare("UPDATE laptops SET estado='prestado' WHERE id_laptop=?")->execute([$r['id_laptop']]);
        }
    }

    if ($a == 'devolver') {
        $p = $pdo->prepare("SELECT * FROM prestamos WHERE id_prestamo=? AND id_estudiante=? AND estado_prestamo='activo'");
        $p->execute([$id, $uid]);

        if ($p = $p->fetch()) {
            $pdo->prepare("UPDATE prestamos SET estado_prestamo='devuelto',fecha_devolucion_real=NOW(),condicion_devolucion='Entregado completo' WHERE id_prestamo=?")->execute([$id]);
            $pdo->prepare("UPDATE laptops SET estado='disponible' WHERE id_laptop=?")->execute([$p['id_laptop']]);
            $pdo->prepare("UPDATE reservaciones SET estado_reservacion='completada' WHERE id_reservacion=?")->execute([$p['id_reservacion']]);
        }
    }

    header('Location: prestamos.php');
    exit;
}

$q = fn($sql) => ($s = $pdo->prepare($sql)) && $s->execute([$uid]) ? $s->fetchAll() : [];

$act = $q("SELECT p.*,l.* FROM prestamos p JOIN laptops l ON l.id_laptop=p.id_laptop WHERE p.id_estudiante=? AND estado_prestamo='activo'");
$res = $q("SELECT r.*,l.* FROM reservaciones r JOIN laptops l ON l.id_laptop=r.id_laptop WHERE r.id_estudiante=? AND estado_reservacion='pendiente' ORDER BY fecha_inicio_programada");
$his = $q("SELECT p.*,l.marca,l.modelo FROM prestamos p JOIN laptops l ON l.id_laptop=p.id_laptop WHERE p.id_estudiante=? AND estado_prestamo='devuelto' ORDER BY fecha_salida DESC");

function acc($a, $id, $t, $c = 'btn out')
{
    return '<form method=post style="flex:1"><input type=hidden name=id value=' . $id . '><button name=a value=' . $a . ' class="' . $c . '">' . $t . '</button></form>';
}

head();
?>
<h1>Mis préstamos</h1>
<p class=muted>Administra tus equipos y reservas</p>
<?php
if (isset($_GET['ok'])) {
    echo '<p class=ok>Reserva creada ✔</p>';
}
?>

<h2>Préstamo activo</h2>
<?php
if (!$act) {
    echo '<p class=muted>No tienes préstamos activos.</p>';
}

foreach ($act as $p):
?>
    <div class=card>
        <span class="b b-prestado">En préstamo</span> <small class=muted>PR-<?=$p['id_prestamo']?></small>
        <div class=row>
            <?=tile($p)?>
            <div>
                <b><?=h($p['marca'].' '.$p['modelo'])?></b><br>
                <small class=muted><?=f($p['fecha_salida'])?> – <?=f($p['fecha_limite_devolucion'])?></small>
            </div>
        </div>
        <div class=row>
            <?=acc('devolver',$p['id_prestamo'],'Simular devolución','btn')?>
        </div>
    </div>
<?php endforeach; ?>

<h2>Reservas activas</h2>
<?php
if (!$res) {
    echo '<p class=muted>Sin reservas. Elige un equipo en el catálogo.</p>';
}

foreach ($res as $r):
?>
    <div class=card>
        <span class="b b-reservado">Pendiente</span> <small class=muted><?=h($r['codigo'])?></small>
        <div class=row>
            <?=tile($r)?>
            <div>
                <b><?=h($r['marca'].' '.$r['modelo'])?></b><br>
                <small class=muted>
                    Recoge: <?=f($r['fecha_inicio_programada'])?>, 09:00<br>
                    Devuelve: <?=f($r['fecha_fin_programada'])?>
                </small>
            </div>
        </div>
        <div class=row>
            <?=acc('cancelar',$r['id_reservacion'],'Cancelar')?>
            <?=acc('entregar',$r['id_reservacion'],'Simular entrega','btn')?>
        </div>
    </div>
<?php endforeach; ?>

<h2>Historial</h2>
<?php
if (!$his) {
    echo '<p class=muted>Aún no tienes préstamos finalizados.</p>';
}

foreach ($his as $p):
    $tarde = strtotime($p['fecha_devolucion_real']) > strtotime($p['fecha_limite_devolucion']);
?>
    <div class=card>
        <span class="b <?=$tarde?'b-late':'b-disponible'?>"><?=$tarde?'Con retraso':'Devuelto a tiempo'?></span> <small class=muted>PR-<?=$p['id_prestamo']?></small><br>
        <b><?=h($p['marca'].' '.$p['modelo'])?></b><br>
        <small class=muted><?=f($p['fecha_salida'])?> – <?=f($p['fecha_devolucion_real'])?></small>
    </div>
<?php endforeach; ?>
<?php foot('prestamos');