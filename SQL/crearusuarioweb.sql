-- Creación del usuario hivicoders para la aplicación web, solo podrá acceder desde la DMZ
CREATE USER 'hivicoders'@'172.16.0.%' IDENTIFIED BY 'Cartaya00_';

-- Crear rol
CREATE ROLE 'rol_app_web';

-- Asignar el un rol al usuario
GRANT 'rol_app_web' TO 'hivicoders'@'172.16.0.%';

-- Asignar privilegios del rol a la base de datos
GRANT SELECT, INSERT, UPDATE, DELETE ON hivemindnet.* TO 'rol_app_web';

-- Activar el rol por defecto para que se aplique nada más loguearse
SET DEFAULT ROLE 'rol_app_web' FOR 'hivicoders'@'172.16.0.%';

-- Recargar privilegios para hacer todo efectivo
FLUSH PRIVILEGES;