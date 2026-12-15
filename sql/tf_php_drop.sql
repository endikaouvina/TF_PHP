/* Se selecciona la base de datos */
USE tf_php;

/* Se eliminan las tablas */
DROP TABLE IF EXISTS noticias;
DROP TABLE IF EXISTS citas;
DROP TABLE IF EXISTS users_login;
DROP TABLE IF EXISTS users_data;

/* Se elimina la base de datos, con todas las tablas (si existen) */
DROP DATABASE IF EXISTS tf_php;
