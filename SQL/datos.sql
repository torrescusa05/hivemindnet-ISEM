use hivemindnet;

-- roles
insert into roles (id_rol, nombre, descripcion) values 
(1, 'Administrador', 'Gestión total de la plataforma y usuarios'),
(2, 'Usuario', 'Cliente estándar registrado con acceso a honeypots'),
(3, 'Noticiero', 'Bot de IA o redactor automatizado de noticias');

-- usuarios
insert into usuarios (id_usuario, email, password, api_key, empresa, nom_contacto, tfno) values
-- admins (ids 1 y 2)
(1, 'jose@hivemindnet.local', '$2a$12$QG9nRbn7JKfY4KSsFf19FeBKWLUkadd5MAfqG5ch7cnLE2Mjlij3m', sha2('jose@hivemindnet.local', 256), 'HiveMindNet', 'Jose', '600111222'),
(2, 'alejandro@hivemindnet.local', '$2a$12$QG9nRbn7JKfY4KSsFf19FeBKWLUkadd5MAfqG5ch7cnLE2Mjlij3m', sha2('alejandro@hivemindnet.local', 256), 'HiveMindNet', 'Alejandro', '600111333'),
-- bot de noticias
(3, 'bot_ia@hivemindnet.local', 'NO_LOGIN_PERMITIDO', sha2('bot_ia_api_key_system', 256), 'HiveMindNet IA', 'CiberBot', '000000000'),
-- clientes normales
(4, 'carlos.ruiz@techcorp.es', '$2a$12$MCBgpZ3DKGEySIrwFd4zY.6WgVWP.mG7ok8qE.GMWImKcmEnSbqEm', sha2('carlos.ruiz@techcorp.es', 256), 'TechCorp Solutions', 'Carlos Ruiz', '610222333'),
(5, 'ana.gomez@innovasystems.com', '$2a$12$MCBgpZ3DKGEySIrwFd4zY.6WgVWP.mG7ok8qE.GMWImKcmEnSbqEm', sha2('ana.gomez@innovasystems.com', 256), 'Innova Systems', 'Ana Gómez', '620333444'),
(6, 'l.martinez@logisticalogic.es', '$2a$12$MCBgpZ3DKGEySIrwFd4zY.6WgVWP.mG7ok8qE.GMWImKcmEnSbqEm', sha2('l.martinez@logisticalogic.es', 256), 'Logística Logic', 'Luis Martínez', '630444555'),
(7, 'm.fernandez@clinicasur.com', '$2a$12$MCBgpZ3DKGEySIrwFd4zY.6WgVWP.mG7ok8qE.GMWImKcmEnSbqEm', sha2('m.fernandez@clinicasur.com', 256), 'Clínica Sur', 'Marta Fernández', '640555666'),
(8, 'j.lopez@bufetelopez.es', '$2a$12$MCBgpZ3DKGEySIrwFd4zY.6WgVWP.mG7ok8qE.GMWImKcmEnSbqEm', sha2('j.lopez@bufetelopez.es', 256), 'Bufete López', 'Javier López', '650666777'),
(9, 'elena.sanchez@retailgroup.com', '$2a$12$MCBgpZ3DKGEySIrwFd4zY.6WgVWP.mG7ok8qE.GMWImKcmEnSbqEm', sha2('elena.sanchez@retailgroup.com', 256), 'Retail Group S.A.', 'Elena Sánchez', '660777888'),
(10, 'd.garcia@construccionesgarcia.es', '$2a$12$MCBgpZ3DKGEySIrwFd4zY.6WgVWP.mG7ok8qE.GMWImKcmEnSbqEm', sha2('d.garcia@construccionesgarcia.es', 256), 'Construcciones García', 'David García', '670888999'),
(11, 's.diaz@agenciadiaz.net', '$2a$12$MCBgpZ3DKGEySIrwFd4zY.6WgVWP.mG7ok8qE.GMWImKcmEnSbqEm', sha2('s.diaz@agenciadiaz.net', 256), 'Agencia Díaz', 'Silvia Díaz', '680999000'),
(12, 'p.romero@educalink.edu', '$2a$12$MCBgpZ3DKGEySIrwFd4zY.6WgVWP.mG7ok8qE.GMWImKcmEnSbqEm', sha2('p.romero@educalink.edu', 256), 'EducaLink', 'Pablo Romero', '690000111'),
(13, 'laura.munoz@hotelmar.com', '$2a$12$MCBgpZ3DKGEySIrwFd4zY.6WgVWP.mG7ok8qE.GMWImKcmEnSbqEm', sha2('laura.munoz@hotelmar.com', 256), 'Hotel Marítimo', 'Laura Muñoz', '611222333'),
(14, 'r.navarro@navarroseguros.es', '$2a$12$MCBgpZ3DKGEySIrwFd4zY.6WgVWP.mG7ok8qE.GMWImKcmEnSbqEm', sha2('r.navarro@navarroseguros.es', 256), 'Navarro Seguros', 'Roberto Navarro', '622333444'),
(15, 'c.torres@torresmotor.com', '$2a$12$MCBgpZ3DKGEySIrwFd4zY.6WgVWP.mG7ok8qE.GMWImKcmEnSbqEm', sha2('c.torres@torresmotor.com', 256), 'Torres Motor', 'Carmen Torres', '633444555'),
(16, 'a.ruano@ruanoarquitectos.es', '$2a$12$MCBgpZ3DKGEySIrwFd4zY.6WgVWP.mG7ok8qE.GMWImKcmEnSbqEm', sha2('a.ruano@ruanoarquitectos.es', 256), 'Ruano Arquitectos', 'Antonio Ruano', '644555666'),
(17, 'm.gil@gilconsultores.net', '$2a$12$MCBgpZ3DKGEySIrwFd4zY.6WgVWP.mG7ok8qE.GMWImKcmEnSbqEm', sha2('m.gil@gilconsultores.net', 256), 'Gil Consultores', 'María Gil', '655666777'),
(18, 'j.dominguez@dominguezycia.com', '$2a$12$MCBgpZ3DKGEySIrwFd4zY.6WgVWP.mG7ok8qE.GMWImKcmEnSbqEm', sha2('j.dominguez@dominguezycia.com', 256), 'Domínguez y Cía', 'Jorge Domínguez', '666777888'),
(19, 's.blanco@blancotecnologia.es', '$2a$12$MCBgpZ3DKGEySIrwFd4zY.6WgVWP.mG7ok8qE.GMWImKcmEnSbqEm', sha2('s.blanco@blancotecnologia.es', 256), 'Blanco Tecnología', 'Sara Blanco', '677888999'),
(20, 'd.vazquez@vazquezabogados.com', '$2a$12$MCBgpZ3DKGEySIrwFd4zY.6WgVWP.mG7ok8qE.GMWImKcmEnSbqEm', sha2('d.vazquez@vazquezabogados.com', 256), 'Vázquez Abogados', 'Daniel Vázquez', '688999000'),
(21, 'p.ramirez@ramirezlogistic.net', '$2a$12$MCBgpZ3DKGEySIrwFd4zY.6WgVWP.mG7ok8qE.GMWImKcmEnSbqEm', sha2('p.ramirez@ramirezlogistic.net', 256), 'Ramírez Logistic', 'Patricia Ramírez', '699000111'),
(22, 'a.jimenez@jimenezindustrial.es', '$2a$12$MCBgpZ3DKGEySIrwFd4zY.6WgVWP.mG7ok8qE.GMWImKcmEnSbqEm', sha2('a.jimenez@jimenezindustrial.es', 256), 'Jiménez Industrial', 'Alberto Jiménez', '610111222'),
(23, 'l.garrido@garridoimport.com', '$2a$12$MCBgpZ3DKGEySIrwFd4zY.6WgVWP.mG7ok8qE.GMWImKcmEnSbqEm', sha2('l.garrido@garridoimport.com', 256), 'Garrido Importaciones', 'Lucía Garrido', '620222333'),
(24, 'empresa-b@hivemindnet.local', '$2a$12$MCBgpZ3DKGEySIrwFd4zY.6WgVWP.mG7ok8qE.GMWImKcmEnSbqEm', sha2('empresa-b@hivemindnet.local', 256), 'Empresa B S.L.', 'Contacto Empresa B', '600123456');

-- asignación de roles (rol_usu)
insert into rol_usu (id_rol, id_usuario) values (1, 1), (1, 2);
insert into rol_usu (id_rol, id_usuario) values (3, 3);
insert into rol_usu (id_rol, id_usuario) values 
(2, 4), (2, 5), (2, 6), (2, 7), (2, 8), (2, 9), (2, 10), (2, 11), (2, 12), (2, 13), (2, 14), (2, 15), (2, 16), (2, 17), (2, 18), 
(2, 19), (2, 20), (2, 21), (2, 22), (2, 23), (2, 24);

-- planes de suscripción
insert into planes (id_plan, nombre, precio_men, max_honeypots, retencion_logs, tipo_soporte, caracteristicas, destacado) values 
(1, 'Básico (PYMES)', 45.00, 1, 30, 'Email en 48h', '{"alertas_email": true, "dashboards": "basicos"}', false),
(2, 'Profesional', 85.00, 3, 90, 'Prioritario 24/7', '{"alertas_email": true, "alertas_sms": true, "dashboards": "avanzados"}', true),
(3, 'Enterprise', 150.00, 10, 365, 'Dedicado', '{"alertas_email": true, "alertas_sms": true, "integracion_siem": true, "dashboards": "personalizados"}', false);

-- suscripciones
insert into suscripciones (id_usuario, id_plan, estado, fecha_inicio) values 
(4, 1, 'Activa', '2026-04-25 10:30:00'), 
(5, 2, 'Activa', '2026-04-30 16:15:00'), 
(6, 3, 'Activa', '2026-05-05 09:00:00'),
(24, 2, 'Activa', '2026-05-01 10:00:00');

-- noticia de prueba (por el bot)
insert into noticias (id_autor, titulo, contenido, categoria, imagen_url) values 
(3, 'Alerta: Nueva vulnerabilidad descubierta en protocolos SSH', 'El equipo automatizado de HiveMindNet ha detectado un aumento del 300% en ataques de fuerza bruta dirigidos a puertos expuestos durante la última semana de mayo. Recomendamos encarecidamente revisar las reglas del firewall y desactivar el acceso por contraseña.', 'Ciberseguridad', '/assets/img/news/ssh-alert.jpg');