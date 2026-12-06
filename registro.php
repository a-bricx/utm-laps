<?php
require 'config.php';

$e = '';

if ($_POST) {
    $d = array_map('trim', $_POST);

    if (!filter_var($d['email'], FILTER_VALIDATE_EMAIL)) {
        $e = 'Escribe un correo válido.';
    } elseif (strlen($d['pw']) < 6) {
        $e = 'La contraseña necesita 6 caracteres o más.';
    } else {
        try {
            $pdo->prepare("INSERT INTO estudiantes(matricula,nombre,apellido,email,carrera,password,semestre) VALUES(?,?,?,?,?,?,?)")->execute([
                $d['mat'],
                $d['nombre'],
                $d['apellido'],
                strtolower($d['email']),
                $d['carrera'],
                password_hash($d['pw'], PASSWORD_DEFAULT),
                $d['sem']
            ]);
            header('Location: login.php?reg=1');
            exit;
        } catch (PDOException $x) {
            $e = 'Esa matrícula o correo ya está registrado.';
        }
    }
}

head();
?>
<h1>Crear cuenta</h1>
<?php
if ($e) {
    echo '<p class=err>' . h($e) . '</p>';
}
?>
<form method=post class=card>
    <label>Matrícula
        <input name=mat required>
    </label>
    <label>Nombre
        <input name=nombre required>
    </label>
    <label>Apellido
        <input name=apellido required>
    </label>
    <label>Correo institucional
        <input type=email name=email required>
    </label>
    <label>Programa
        <input name=carrera value="Ing. en Sistemas">
    </label>
    <label>Semestre
        <input name=sem value="6.º">
    </label>
    <label>Contraseña
        <input type=password name=pw required>
    </label>
    <button class=btn>Registrarme</button>
</form>
<p class=c><a href=login.php>Ya tengo cuenta</a></p>
<?php foot();