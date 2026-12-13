# Sistema de Gestión Académica y Proyección de Malla — UCEN

Proyecto desarrollado en **PHP (PDO + Arquitectura MVC)**, **Bootstrap 5** y **MariaDB/MySQL** para la asignatura Taller Integrador.

## Requisitos e Instalación
1. Copiar la carpeta en `htdocs/` de XAMPP y levantar **Apache** y **MySQL**.
2. En `http://localhost/phpmyadmin`, crear una base de datos vacía llamada **`taller_integrador`** con cotejamiento **`utf8mb4_unicode_ci`**.
3. Importar el archivo **`taller_integrador.sql`** (incluye tablas, datos, 4 triggers y 3 procedimientos almacenados).
4. Abrir `http://localhost/Taller_Allendes_Vicencio/controlador.php`.

## Credenciales de Prueba (Contraseña: `123456`)
* **Administrador:** `21.123.456-7` (CRUD estudiantes con foto, gestión de usuarios y auditoría de triggers)
* **Estudiante:** `22027541-8` / `21928109-9` (Historial académico, resumen SCT y proyección de ramos por prerrequisitos)
