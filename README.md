# SGPEC – simulador (PHP + MySQL local)
1. XAMPP: inicia Apache y MySQL.
2. Crea una carpeta llamada "sgpec" a C:\xampp\htdocs\
3. phpMyAdmin: importa prestamo_utm.sql (si aún no existe la BD).
4. Abre http://localhost/sgpec/instalar.php (una sola vez): corrige la BD y crea datos demo.
5. Entra a http://localhost/sgpec/login.php  →  carlos.gomez@utm.edu / 123456
6. Flujo: Equipos → detalle → Reservar → Mis préstamos → "Simular entrega" → "Simular devolución".
Cambios a la BD: estudiantes + password, rol, semestre | laptops + codigo, procesador, ram, almacenamiento, sistema, pulgadas (+4 equipos demo) | reservaciones.estado + 'pendiente','confirmada'.
Módulos: auth (login/registro/logout/perfil) = login.php, registro.php, logout.php, perfil.php · laptops = equipos.php, equipo.php · disponibilidad/préstamos = reservar.php, prestamos.php
