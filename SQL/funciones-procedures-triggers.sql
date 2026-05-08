-- función para obtener el plan activo del usuario
create or replace function verplanactivo(p_id_usuario int) returns varchar(50)
begin
    declare v_nombre_plan varchar(50);
    
    select p.nombre into v_nombre_plan from suscripciones s
    join planes p on s.id_plan = p.id_plan
    where s.id_usuario = p_id_usuario and s.estado = 'activa'
    limit 1;
    
    if v_nombre_plan is null then
        return 'Sin plan activo';
    end if;
    
    return v_nombre_plan;
end;

-- procedure para actualizar plan de suscripción
create or replace procedure planmejora(in p_id_usuario int, in p_id_nuevo_plan int)
begin
    update suscripciones 
    set estado = 'cancelada', fecha_final = current_timestamp
    where id_usuario = p_id_usuario and estado = 'activa';
    
    insert into suscripciones (id_usuario, id_plan, estado, fecha_inicio, fecha_final) 
    values (p_id_usuario, p_id_nuevo_plan, 'activa', current_timestamp, NULL);
end;

-- trigger para seguridad de usuarios (nuevos usuarios)
create or replace trigger mayusaminus
before insert on usuarios
for each row
begin
    -- 1. forzar el email a minúsculas siempre
    set new.email = lower(new.email);
    
    -- 2. si el backend no envía la api key, la generamos por seguridad
    if new.api_key is null then
        set new.api_key = sha2(new.email, 256);
    end if;
end;

-- event para borrar logs diariamente a las 3 am
create event limpieza_logs
on schedule every 1 day starts (timestamp(current_date) + interval 3 hour)
do
begin
    delete l from logs_honeypots l
    join suscripciones s on l.id_usuario = s.id_usuario and s.estado = 'activa'
    join planes p on s.id_plan = p.id_plan
    where datediff(now(), l.timestamp) > p.retencion_logs;
end;