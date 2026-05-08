drop database if exists hivemindnet;
create database hivemindnet;
use hivemindnet;

-- tabla de roles
create table roles (
    id_rol int auto_increment primary key,
    nombre varchar(50) not null unique,
    descripcion varchar(255)
);

-- tabla de usuarios
create table usuarios (
    id_usuario int auto_increment primary key,
    email varchar(100) not null unique,
    password varchar(255) not null,
    api_key varchar(64) unique,
    empresa varchar(100),
    nom_contacto varchar(100),
    tfno varchar(20),
    ultimo_acceso datetime
);

-- rol_usu
create table rol_usu (
    id_rol int,
    id_usuario int,
    primary key (id_rol, id_usuario),
    foreign key (id_rol) references roles(id_rol) on delete cascade,
    foreign key (id_usuario) references usuarios(id_usuario) on delete cascade
);

-- tabla de planes
create table planes (
    id_plan int auto_increment primary key,
    nombre varchar(100) not null unique,
    precio_men decimal(10,2) not null,
    max_honeypots int not null,
    retencion_logs int,
    tipo_soporte varchar(50),
    caracteristicas text,
    destacado boolean default false -- se mantiene en 0
);

-- tabla de suscripciones
create table suscripciones (
    id_suscripcion int auto_increment primary key,
    id_usuario int not null,
    id_plan int not null,
    estado enum('activa', 'cancelada', 'vencida', 'pendiente') not null default 'activa',
    fecha_inicio datetime not null default current_timestamp,
    fecha_final datetime,
    foreign key (id_usuario) references usuarios(id_usuario) on delete cascade,
    foreign key (id_plan) references planes(id_plan) on delete cascade
);

-- tabla de noticias
create table noticias (
    id_noticia int auto_increment primary key,
    id_autor int,
    titulo varchar(255) not null,
    contenido text not null,
    categoria varchar(100),
    imagen_url varchar(255),
    fecha_pub datetime default current_timestamp,
    foreign key (id_autor) references usuarios(id_usuario) on delete set null
);

-- tabla de mensaje_contacto
create table mensaje_contacto (
    id_mensaje int auto_increment primary key,
    id_usuario int null,
    nombre varchar(100) not null,
    email varchar(100) not null,
    asunto varchar(150),
    mensaje text not null,
    ip_origen varchar(45),
    leido boolean default false,
    politica_privv boolean not null,
    fecha_env datetime default current_timestamp,
    foreign key (id_usuario) references usuarios(id_usuario) on delete set null
);

-- tabla logs honeypots
create table logs_honeypots (
    id_log int auto_increment primary key,
    id_usuario int not null,
    tipo_honeypot varchar(50) not null default 'cowrie',
    session_id varchar(64) not null,
    timestamp datetime default current_timestamp,
    ip_atacante varchar(45),
    usuario_usado varchar(100),
    password_usada varchar(100),
    comandos_ejecutados text,
    urls_descargadas text,
    detalles_extra json, 
    foreign key (id_usuario) references usuarios(id_usuario) on delete cascade;
);