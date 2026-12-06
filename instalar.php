<?php // Ejecútalo UNA vez: http://localhost/sgpec/instalar.php
require 'config.php';

$tiene = fn($t, $c) => $pdo->query("SHOW COLUMNS FROM $t LIKE '$c'")->fetch();

if (!$tiene('estudiantes', 'password')) {
    $pdo->exec("ALTER TABLE estudiantes ADD password VARCHAR(255) NOT NULL DEFAULT '', ADD rol ENUM('alumno','admin') NOT NULL DEFAULT 'alumno', ADD semestre VARCHAR(20) DEFAULT NULL");
}

if (!$tiene('laptops', 'codigo')) {
    $pdo->exec("ALTER TABLE laptops ADD codigo VARCHAR(10) DEFAULT NULL, ADD procesador VARCHAR(50) DEFAULT NULL, ADD ram VARCHAR(20) DEFAULT NULL, ADD almacenamiento VARCHAR(30) DEFAULT NULL, ADD sistema VARCHAR(30) DEFAULT 'Windows 11', ADD pulgadas TINYINT DEFAULT 14");
}

$pdo->exec("ALTER TABLE reservaciones MODIFY estado_reservacion ENUM('pendiente','confirmada','activa','completada','cancelada') DEFAULT 'pendiente'");

$pdo->prepare("UPDATE estudiantes SET password=?, semestre='7.º' WHERE password=''")->execute([password_hash('123456', PASSWORD_DEFAULT)]);

$pdo->exec("UPDATE laptops SET codigo='EQ-042',procesador='Core i5',ram='16 GB',almacenamiento='512 GB SSD' WHERE id_laptop=1");
$pdo->exec("UPDATE laptops SET codigo='EQ-018',procesador='Core i5',ram='8 GB',almacenamiento='256 GB SSD' WHERE id_laptop=2");

if ($pdo->query("SELECT COUNT(*) FROM laptops")->fetchColumn() < 6) {
    $i = $pdo->prepare("INSERT INTO laptops(numero_serie,marca,modelo,estado,codigo,procesador,ram,almacenamiento,pulgadas,sistema) VALUES(?,?,?,?,?,?,?,?,?,?)");

    foreach ([
        ['SN-LEN-003', 'Lenovo', 'ThinkPad E14', 'mantenimiento', 'EQ-027', 'Ryzen 5', '16 GB', '512 GB SSD', 14, 'Windows 11'],
        ['SN-ACE-004', 'Acer', 'TravelMate P2', 'disponible', 'EQ-031', 'Core i5', '8 GB', '256 GB SSD', 15, 'Windows 11'],
        ['SN-MAC-005', 'Apple', 'MacBook Air M1', 'disponible', 'EQ-050', 'Apple M1', '8 GB', '256 GB SSD', 13, 'macOS'],
        ['SN-HP-006', 'HP', 'EliteBook 840', 'prestado', 'EQ-033', 'Core i7', '16 GB', '512 GB SSD', 14, 'Windows 11']
    ] as $r) {
        $i->execute($r);
    }
}

echo 'Listo ✔ Base actualizada. <a href="login.php">Ir al login</a> (carlos.gomez@utm.edu / 123456)';