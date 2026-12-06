<?php
require 'config.php';
need();
$u = yo();
$id = (int)($_GET['id'] ?? $_POST['id'] ?? 0);

$s = $pdo->prepare("SELECT * FROM laptops WHERE id_laptop=?");
$s->execute([$id]);
$l = $s->fetch();

if (!$l) {
    die('Equipo no encontrado');
}

$i = $_POST['i'] ?? date('Y-m-d', strtotime('+1 day'));
$f = $_POST['f'] ?? date('Y-m-d', strtotime('+5 days'));
$err = '';

if ($_POST) {
    if ($i < date('Y-m-d') || $f < $i) {
        $err = 'Revisa las fechas: la devolución debe ser igual o posterior al inicio.';
    } elseif (empty($_POST['ok'])) {
        $err = 'Acepta las condiciones para continuar.';
    } elseif ($l['estado'] == 'mantenimiento') {
        $err = 'Este equipo está en mantenimiento.';
    } else {
        $c = $pdo->prepare("SELECT COUNT(*) FROM reservaciones WHERE id_laptop=? AND estado_reservacion IN('pendiente','confirmada','activa') AND DATE(fecha_inicio_programada)<=? AND DATE(fecha_fin_programada)>=?");
        $c->execute([$id, $f, $i]);

        if ($c->fetchColumn()) {
            $err = 'Ese equipo ya está reservado en esas fechas. Prueba otras.';
        } else {
            $pdo->prepare("INSERT INTO reservaciones(id_estudiante,id_laptop,fecha_inicio_programada,fecha_fin_programada) VALUES(?,?,?,?)")->execute([
                $u['id_estudiante'],
                $id,
                "$i 09:00:00",
                "$f 17:00:00"
            ]);
            header('Location: prestamos.php?ok=1');
            exit;
        }
    }
}

head();
?>
<div class=row>
    <a class=back href="equipo.php?id=<?=$id?>">←</a>
    <h1>Reservar equipo</h1>
</div>

<div class="card row">
    <?=tile($l)?>
    <div>
        <?=badge($l['estado'])?><br>
        <b><?=h($l['marca'].' '.$l['modelo'])?></b>
    </div>
</div>
<?php
if ($err) {
    echo '<p class=err>' . h($err) . '</p>';
}
?>
<form method=post>
    <input type=hidden name=id value=<?=$id?>>
    <h2>Fechas del préstamo</h2>

    <div class=grid>
        <label class=card>Inicio (desde 09:00)
            <input type=date name=i id=i value="<?=h($i)?>" min="<?=date('Y-m-d')?>" required>
        </label>
        <label class=card>Devolución (antes de 17:00)
            <input type=date name=f id=f value="<?=h($f)?>" required>
        </label>
    </div>

    <p class=info>Duración: <b id=d></b> día(s)</p>

    <div class=card>
        <b>Condiciones del préstamo</b>
        <p class=muted>• Presenta tu credencial al recoger el equipo.<br>• Devuélvelo con cargador y sin daños en la fecha indicada.</p>
        <label class=chk>
            <input type=checkbox name=ok value=1> Acepto las condiciones de uso responsable
        </label>
    </div>

    <div class=card>
        <div class=row>
            <span>Equipo</span>
            <b><?=h($l['marca'].' '.$l['modelo'])?></b>
        </div>
        <div class=row>
            <span>Total</span>
            <b style="color:#2563eb">Sin costo</b>
        </div>
    </div>

    <button class=btn>Confirmar reserva</button>
</form>

<script>
    const a = i, b = f, o = d;

    function c() {
        o.textContent = Math.max(1, Math.round((new Date(b.value) - new Date(a.value)) / 864e5) + 1);
    }

    a.oninput = b.oninput = c;
    c();
</script>
<?php foot('equipos');