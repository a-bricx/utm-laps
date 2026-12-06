<?php
require 'config.php';
need();
$u = yo();
$i = strtoupper(substr($u['nombre'], 0, 1) . substr($u['apellido'], 0, 1));

head();
?>
<h1>Perfil</h1>
<p class=muted>Tu información y preferencias</p>

<div class="card c">
    <div class=av><?=$i?></div>
    <h2><?=h($u['nombre'].' '.$u['apellido'])?></h2>
    <p class=muted>
        Matrícula <?=h($u['matricula'])?><br>
        <?=h($u['email'])?>
    </p>
    <span class="b b-disponible">Estudiante activo</span>
</div>

<h2>Información académica</h2>
<div class=grid>
    <div class=card>
        <small class=muted>Programa</small><br>
        <b><?=h($u['carrera'])?></b>
    </div>
    <div class=card>
        <small class=muted>Semestre</small><br>
        <b><?=h($u['semestre'])?></b>
    </div>
</div>

<a class="btn out" style="color:#dc2626" href=logout.php>Cerrar sesión</a>
<?php foot('perfil');