# SITIO WEB

Se trata de un sitio web en el que cualquier visitante se puede registrar como usuario y solicitar, editar y eliminar citas; y los administradores podrán crear, editar y eliminar usuarios, citas de usuarios y noticias, además de ver sus correspondientes listados.

## CREACIÓN DE LA BASE DE DATOS

En el archivo `sql/tf_php.sql`, se incluyen sentencias para crear la base de datos y cada una de sus tablas.

## INTRODUCCIÓN DE DATOS DEMO EN LA BASE DE DATOS

En el archivo `sql/tf_php_data_demo.sql`, se incluyen sentencias con datos demo para poder acceder y explorar todo el sitio web. Los datos de acceso a los diferentes administradores y usuarios son los siguientes:

- Usuario: `admin1`, contraseña: `aA1+++++++++` (rol: `admin`).
- Usuario: `admin2`, contraseña: `aA1+++++++++` (rol: `admin`).
- Usuario: `admin3`, contraseña: `aA1+++++++++` (rol: `admin`).
- Usuario: `user1`, contraseña: `aA1+++++++++` (rol: `user`).
- Usuario: `user2`, contraseña: `aA1+++++++++` (rol: `user`).
- Usuario: `user3`, contraseña: `aA1+++++++++` (rol: `user`).

## RESETEO DE LA BASE DE DATOS

En el archivo `sql/tf_php_drop.sql`, se incluyen sentencias para eliminar tablas sueltas o la base de datos entera.
