-- ============================================================
--  MARCADOR360 — Quiniela Mundial 2026
--  Partidos de la Jornada 1 (fase de grupos) + especiales
--  Fuente: calendario oficial FIFA / RTVC Noticias
-- ============================================================

-- Añadimos columna de puntos al usuario (si no existe)
ALTER TABLE usuario ADD COLUMN IF NOT EXISTS puntos INT DEFAULT 0;

-- Tabla de partidos de la quiniela
CREATE TABLE IF NOT EXISTS quiniela_partido (
    id            INT AUTO_INCREMENT PRIMARY KEY,
    jornada       VARCHAR(60)  NOT NULL DEFAULT 'Jornada 1',
    equipo_local  VARCHAR(60)  NOT NULL,
    equipo_visit  VARCHAR(60)  NOT NULL,
    fecha         VARCHAR(20)  DEFAULT NULL,
    goles_local   TINYINT      DEFAULT NULL,
    goles_visit   TINYINT      DEFAULT NULL,
    es_especial   TINYINT(1)   NOT NULL DEFAULT 0,
    activo        TINYINT(1)   NOT NULL DEFAULT 1
);

-- Tabla de pronósticos
CREATE TABLE IF NOT EXISTS quiniela_pronostico (
    id               INT AUTO_INCREMENT PRIMARY KEY,
    usuario_id       INT  NOT NULL,
    partido_id       INT  NOT NULL,
    goles_local      TINYINT NOT NULL,
    goles_visit      TINYINT NOT NULL,
    puntos_obtenidos TINYINT DEFAULT NULL,
    created_at       TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY unique_pronostico (usuario_id, partido_id)
);

-- Tabla de canje de premios
CREATE TABLE IF NOT EXISTS quiniela_canje (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    usuario_id  INT NOT NULL,
    premio      VARCHAR(100) NOT NULL,
    puntos_cost INT NOT NULL,
    estado      ENUM('pendiente','enviado') DEFAULT 'pendiente',
    created_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- ============================================================
--  PARTIDOS — JORNADA 1 (completa, ordenada por fecha/grupo)
-- ============================================================

TRUNCATE TABLE quiniela_partido;

-- 11 junio — Grupo A
INSERT INTO quiniela_partido (jornada, equipo_local, equipo_visit, fecha, es_especial) VALUES
('Grupo A', 'México',       'Sudáfrica',      '11 Jun', 1),
('Grupo A', 'Corea del Sur','Rep. Checa',     '11 Jun', 0);

-- 12 junio — Grupos B y D
INSERT INTO quiniela_partido (jornada, equipo_local, equipo_visit, fecha, es_especial) VALUES
('Grupo B', 'Canadá',       'Bosnia y Herz.', '12 Jun', 0),
('Grupo D', 'Estados Unidos','Paraguay',      '12 Jun', 0);

-- 13 junio — Grupos B, C y D
INSERT INTO quiniela_partido (jornada, equipo_local, equipo_visit, fecha, es_especial) VALUES
('Grupo B', 'Qatar',        'Suiza',          '13 Jun', 0),
('Grupo C', 'Brasil',       'Marruecos',      '13 Jun', 1),
('Grupo C', 'Haití',        'Escocia',        '13 Jun', 0),
('Grupo D', 'Australia',    'Turquía',        '13 Jun', 0);

-- 14 junio — Grupos E y F
INSERT INTO quiniela_partido (jornada, equipo_local, equipo_visit, fecha, es_especial) VALUES
('Grupo E', 'Alemania',     'Curazao',        '14 Jun', 0),
('Grupo F', 'Países Bajos', 'Japón',          '14 Jun', 1),
('Grupo E', 'Costa de Marfil','Ecuador',      '14 Jun', 0),
('Grupo F', 'Suecia',       'Túnez',          '14 Jun', 0);

-- 15 junio — Grupos G y H
INSERT INTO quiniela_partido (jornada, equipo_local, equipo_visit, fecha, es_especial) VALUES
('Grupo H', 'España',       'Cabo Verde',     '15 Jun', 1),
('Grupo G', 'Bélgica',      'Egipto',         '15 Jun', 0),
('Grupo H', 'Arabia Saudí', 'Uruguay',        '15 Jun', 0),
('Grupo G', 'Irán',         'Nueva Zelanda',  '15 Jun', 0);

-- 16 junio — Grupos I y J
INSERT INTO quiniela_partido (jornada, equipo_local, equipo_visit, fecha, es_especial) VALUES
('Grupo I', 'Francia',      'Senegal',        '16 Jun', 1),
('Grupo I', 'Iraq',         'Noruega',        '16 Jun', 0),
('Grupo J', 'Argentina',    'Argelia',        '16 Jun', 0),
('Grupo J', 'Austria',      'Jordania',       '16 Jun', 0);

-- 17 junio — Grupos K y L
INSERT INTO quiniela_partido (jornada, equipo_local, equipo_visit, fecha, es_especial) VALUES
('Grupo K', 'Portugal',     'R.D. del Congo', '17 Jun', 0),
('Grupo L', 'Inglaterra',   'Croacia',        '17 Jun', 1),
('Grupo L', 'Ghana',        'Panamá',         '17 Jun', 0),
('Grupo K', 'Uzbekistán',   'Colombia',       '17 Jun', 0);
