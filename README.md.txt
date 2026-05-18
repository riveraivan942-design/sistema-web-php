# Sistema Web de Autenticación

Sistema web desarrollado en PHP, MySQL y Bootstrap 5 que permite el registro e inicio de sesión de usuarios, manejo de sesiones, actualización de perfil y cambio seguro de contraseña.

## Funcionalidades

- Registro de usuarios
- Inicio de sesión
- Manejo de sesiones
- Perfil privado
- Actualización de datos
- Cambio seguro de contraseña
- Cierre de sesión

## Tecnologías utilizadas

- PHP
- MySQL
- Bootstrap 5
- PDO
- XAMPP

## Requisitos

- PHP 8 o superior
- MySQL
- XAMPP
- Navegador web

## Instalación

1. Descargar o clonar el proyecto.
2. Copiar la carpeta en:

```text
htdocs
```

3. Iniciar Apache y MySQL desde XAMPP.
4. Crear la base de datos:

```text
sistema_usuarios
```

5. Importar el archivo:

```text
sistema_usuarios.sql
```

6. Configurar el puerto MySQL en:

```text
conexion.php
```

7. Abrir el proyecto en el navegador:

```text
http://localhost/mis_pruebas_php
```

## Seguridad Implementada

- Uso de password_hash()
- Uso de password_verify()
- Validación de formularios
- Manejo de sesiones con $_SESSION
- Protección de páginas privadas
- Prepared Statements con PDO

## Autor

Proyecto realizado con PHP y MySQL para práctica de autenticación y manejo seguro de sesiones.