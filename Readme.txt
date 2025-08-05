===========================================
PROYECTO BE LEON - SISTEMA DE GESTIÓN ADMINISTRATIVO
===========================================

DESCRIPCIÓN:
------------
Este proyecto consiste en un sistema web para la gestión de productos, clientes y usuarios de la empresa Be Leon. Incluye funcionalidades como el registro, edición y consulta de productos, categorías, clases, clientes y usuarios, integrando HTML, CSS, JavaScript, PHP y conexión a base de datos MySQL.

REQUISITOS:
-----------
- XAMPP o similar (con Apache y MySQL activos)
- PHP 7.4 o superior
- Navegador web actualizado
- Editor de código (opcional): Visual Studio Code, Sublime Text, etc.

INSTALACIÓN Y CONFIGURACIÓN:
----------------------------
1. Copiar la carpeta del proyecto 'BeLeon' en el directorio:
   C:\xampp\htdocs\Backoffice

2. Iniciar Apache y MySQL desde XAMPP.

3. Importar la base de datos:
   - Abrir phpMyAdmin: http://localhost/phpmyadmin
   - Crear una nueva base de datos llamada: **be_leon_bd**
   - Importar el archivo SQL incluido: **be_leon_bd.sql**

4. Acceder al proyecto desde el navegador:
   http://localhost/Backoffice

ESTRUCTURA DEL PROYECTO:
------------------------
- config/           → Conexión a la base de datos
- controllers/      → Lógica de control por módulo (Producto, Cliente, Usuario)
- models/           → Consultas y funciones relacionadas con la base de datos
- views/            → Archivos HTML/PHP que forman la interfaz del usuario
- assets/           → CSS, JS, imágenes
- index.php         → Entrada principal del sistema

CREDENCIALES DE ACCESO (si aplica):
-----------------------------------
Usuario: admin
Contraseña: admin123

DESARROLLADO POR:
-----------------
Kelly Maricela Zapata Chavarría	 
Nombre del curso: ADSO / ficha: 2879707  
29/07/2025