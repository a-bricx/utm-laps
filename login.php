<?php
require 'config.php';

$e = '';

if ($_POST) {
    $s = $pdo->prepare("SELECT * FROM estudiantes WHERE email=? OR matricula=?");
    $s->execute([trim($_POST['id']), trim($_POST['id'])]);
    $u = $s->fetch();

    if ($u && password_verify($_POST['pw'], $u['password'])) {
        session_regenerate_id(true);
        $_SESSION['u'] = $u;
        header('Location: index.php');
        exit;
    }

    $e = 'Correo, matrícula o contraseña incorrectos.';
}

head();
?>
<div class=hero><img src=favicon.png alt="UTM Laps" style="width:80px;height:80px;object-fit:contain"></div>
<h1>UTM Laps</h1>
<p class=muted>Préstamo de Laptops</p>
<?php
if (isset($_GET['reg'])) {
    echo '<p class=ok>Cuenta creada. Inicia sesión.</p>';
}

if ($e) {
    echo '<p class=err>' . h($e) . '</p>';
}
?>
<form method=post class=card>
    <label>Correo o matrícula
        <input name=id required>
    </label>
    <label>Contraseña
        <input type=password name=pw required>
    </label>
    <button class=btn>Entrar</button>
</form>
<p class=c><a href=registro.php>Crear cuenta</a></p>
<p class="muted c">Prueba: carlos.gomez@utm.edu / 123456</p>
<?php foot();