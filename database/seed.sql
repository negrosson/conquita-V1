-- ============================================================================
-- Plataforma Conquista - Datos Iniciales Realistas (Seed)
-- ============================================================================

USE `plataforma_conquista`;

SET FOREIGN_KEY_CHECKS = 0;
TRUNCATE TABLE `mensajes_contacto`;
TRUNCATE TABLE `avisos_enviados`;
TRUNCATE TABLE `sostenibilidad_eds`;
TRUNCATE TABLE `importaciones_staging`;
TRUNCATE TABLE `participaciones_resultados`;
TRUNCATE TABLE `evento_traducciones`;
TRUNCATE TABLE `eventos`;
TRUNCATE TABLE `codigos_otp`;
TRUNCATE TABLE `corredores`;
TRUNCATE TABLE `disciplinas`;
TRUNCATE TABLE `usuarios_admin`;
SET FOREIGN_KEY_CHECKS = 1;

-- 1. Administradores (clave demo: conquista2026)
INSERT INTO `usuarios_admin` (`id`, `nombre`, `email`, `password_hash`, `rol`, `activo`) VALUES
(1, 'Omar (Director General)', 'omar@conquistachile.cl', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'director', 1),
(2, 'Equipo Operaciones', 'operaciones@conquistachile.cl', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'operaciones', 1);

-- 2. Disciplinas oficiales
INSERT INTO `disciplinas` (`id`, `slug`, `nombre`, `color_badge`, `icono`) VALUES
(1, 'mtb-cvo', 'MTB / CVO', 'orange', 'bike'),
(2, 'antillanca-trail', 'Antillanca Trail', 'lime', 'mountain'),
(3, 'naf-aguas-frias', 'NAF Aguas Frías', 'sky', 'waves'),
(4, 'swimrun', 'SwimRun', 'emerald', 'activity');

-- 3. Eventos 2025-2027
INSERT INTO `eventos` (`id`, `disciplina_id`, `slug`, `nombre`, `edicion_anio`, `fecha_evento`, `hora_largada`, `lugar`, `punto_encuentro`, `cupos_totales`, `cupos_ocupados`, `valor_clp`, `estado_climatico`, `mensaje_clima`, `destacado`) VALUES
(1, 1, 'cvo-2027', 'Conquista Volcán Osorno (CVO) 2027', 2027, '2027-01-23', '08:00 hrs', 'Parque Nacional Vicente Pérez Rosales', 'Las Cascadas, Puerto Octay — Costanera Norte', 450, 312, 65000, 'verde', 'Circuito Las Cascadas despejado · Largada 08:00 hrs', 1),
(2, 2, 'antillanca-trail-2026', 'Antillanca Trail Run 2026', 2026, '2026-12-19', '07:30 hrs', 'Centro de Ski Antillanca, Puyehue', 'Refugio Andino Antillanca (1.040 m s.n.m.)', 320, 278, 52000, 'amarillo', 'Viento 45 km/h en filo Casablanca · Cortaviento obligatorio', 1),
(3, 4, 'swimrun-patagonia-2026', 'Circuito Binacional SwimRun 2026', 2026, '2026-12-12', '09:00 hrs', 'Lago Rupanco & Paso Cardenal Samoré', 'Muelle Bahía Rupanco, Sector Piedras Negras', 200, 164, 78000, 'verde', 'Lago Rupanco 13.5°C · Neopreno y boya obligatorios', 1),
(4, 3, 'naf-rupanco-2026', 'Natación en Aguas Frías (NAF) 2026', 2026, '2026-03-21', '10:00 hrs', 'Lago Rupanco, Región de Los Lagos', 'Playa El Islote, Puerto Octay', 180, 152, 42000, 'verde', 'Travesía 5K finalizada · Seguridad náutica completa', 0),
(5, 1, 'cvo-2026', 'Conquista Volcán Osorno (CVO) 2026', 2026, '2026-01-24', '08:00 hrs', 'Volcán Osorno, Puerto Octay', 'Las Cascadas, Puerto Octay', 420, 398, 60000, 'verde', 'Edición 2026 completada con récord de asistencia internacional.', 0),
(6, 1, 'cvo-2025', 'Conquista Volcán Osorno (CVO) 2025', 2025, '2025-01-25', '08:00 hrs', 'Volcán Osorno, Puerto Octay', 'Las Cascadas, Puerto Octay', 400, 345, 55000, 'verde', 'Edición histórica 2025 finalizada.', 0),
(7, 2, 'antillanca-trail-2025', 'Antillanca Trail Run 2025', 2025, '2025-11-15', '07:30 hrs', 'Antillanca, Puyehue', 'Refugio Andino Antillanca', 300, 241, 48000, 'verde', 'Edición 2025 finalizada.', 0),
(8, 3, 'naf-rupanco-2025', 'Natación en Aguas Frías (NAF) 2025', 2025, '2025-03-22', '10:00 hrs', 'Lago Rupanco', 'Playa El Islote, Puerto Octay', 160, 138, 39000, 'verde', 'Edición 2025 finalizada.', 0),
(9, 4, 'swimrun-patagonia-2025', 'Circuito Binacional SwimRun 2025', 2025, '2025-12-13', '09:00 hrs', 'Lago Rupanco', 'Muelle Bahía Rupanco', 180, 140, 72000, 'verde', 'Edición 2025 finalizada.', 0);

-- 4. Traducciones multi-idioma (ES, DE-CH, FR-CH, EN) para eventos principales
INSERT INTO `evento_traducciones` (`evento_id`, `idioma`, `titulo`, `descripcion`, `altimetria_m`, `distancia_km`, `dificultad`, `equipamiento_obligatorio`, `itinerario_guia`) VALUES
-- CVO 2027
(1, 'es', 'Conquista Volcán Osorno (CVO) 2027', 'La clásica vuelta de MTB y Gravel rodeando el macizo del Volcán Osorno por senderos volcánicos, ceniza compacta y bosque siempreverde.', 2150, 82.00, 'Alta / Épica', 'Casco certificado, kit de reparación, 1.5L hidratación, cortaviento y luz trasera.', '06:45 Entrega kits Las Cascadas · 08:00 Largada oficial · 14:30 Premiación y feria local EDS.'),
(1, 'en', 'Conquista Volcán Osorno (CVO) 2027', 'The iconic MTB & Gravel loop around Osorno Volcano across volcanic ash singletracks, lava fields and temperate rainforest.', 2150, 82.00, 'High / Epic', 'Certified helmet, puncture repair kit, 1.5L hydration, windbreaker and rear light.', '06:45 Kit check-in Las Cascadas · 08:00 Official start · 14:30 Awards & local EDS fair.'),
(1, 'de_ch', 'Conquista Volcán Osorno (CVO) 2027', 'Die legendäre MTB- und Gravel-Rundfahrt um den Vulkan Osorno über Vulkanasche, Lavafelder und patagonischen Regenwald.', 2150, 82.00, 'Anspruchsvoll / Episch', 'Geprüfter Velohelm, Flickzeug, 1.5L Trinksystem, Windjacke und Rücklicht.', '06:45 Startnummernausgabe Las Cascadas · 08:00 Start · 14:30 Siegerehrung & lokaler Markt.'),
(1, 'fr_ch', 'Conquista Volcán Osorno (CVO) 2027', 'La boucle mythique VTT & Gravel autour du volcan Osorno à travers cendres volcaniques et forêt australe.', 2150, 82.00, 'Élevée / Épique', 'Casque homologué, kit de réparation, 1.5L d''hydratation, coupe-vent et feu arrière.', '06:45 Retrait dossards Las Cascadas · 08:00 Départ · 14:30 Remise des prix & marché local.'),

-- Antillanca Trail 2026
(2, 'es', 'Antillanca Trail Run 2026', 'Ascenso técnico por cráteres cordilleranos, filos volcánicos y bosque de lengas en el Parque Nacional Puyehue.', 1850, 32.00, 'Media-Alta', 'Cortaviento impermeable 10.000mm, manta térmica, silbato, 1L agua y teléfono con carga.', '06:30 Briefing técnico · 07:30 Largada 32K · 12:30 Tercer tiempo sostenible en Refugio.'),
(2, 'en', 'Antillanca Trail Run 2026', 'Technical alpine trail climbing volcanic craters and lenga beech ridges in Puyehue National Park.', 1850, 32.00, 'Medium-High', 'Waterproof jacket 10,000mm, thermal blanket, whistle, 1L water and charged phone.', '06:30 Technical briefing · 07:30 32K Start · 12:30 Sustainable recovery meal at Refugio.'),
(2, 'de_ch', 'Antillanca Trail Run 2026', 'Technischer Alpintrail über Vulkankrater und Berggrate im Nationalpark Puyehue.', 1850, 32.00, 'Mittel-Hoch', 'Wasserdichte Jacke 10.000mm, Rettungsdecke, Pfeife, 1L Wasser und geladenes Handy.', '06:30 Briefing · 07:30 Start 32K · 12:30 Nachhaltiges Mittagessen in der Hütte.'),
(2, 'fr_ch', 'Antillanca Trail Run 2026', 'Trail alpin technique sur les cratères volcaniques et crêtes du Parc National Puyehue.', 1850, 32.00, 'Moyenne-Élevée', 'Veste imperméable 10.000mm, couverture de survie, sifflet, 1L d''eau et téléphone chargé.', '06:30 Briefing · 07:30 Départ 32K · 12:30 Repas local durable au Refuge.'),

-- SwimRun 2026
(3, 'es', 'Circuito Binacional SwimRun 2026', 'Desafío de resistencia alternando tramos de nado en aguas cristalinas del Lago Rupanco y senderos cordilleranos.', 920, 24.50, 'Alta', 'Traje de neopreno SwimRun, boya de seguridad, gorro alta visibilidad y zapatillas con drenaje.', '07:45 Revisión de equipo · 09:00 Largada desde muelle · 13:00 Cierre binacional.'),
(3, 'en', 'Binational SwimRun Circuit 2026', 'Endurance challenge alternating open-water swims in Lake Rupanco and Andean forest trails.', 920, 24.50, 'High', 'SwimRun wetsuit, tow float buoy, high-vis swim cap and trail drainage shoes.', '07:45 Gear check · 09:00 Pier start · 13:00 Binational closing ceremony.'),
(3, 'de_ch', 'Binationaler SwimRun Circuit 2026', 'Ausdauerwettkampf zwischen Freiwasserschwimmen im Lago Rupanco und Anden-Trails.', 920, 24.50, 'Hoch', 'SwimRun-Neoprenanzug, Sicherheitsboje, gut sichtbare Badekappe und Trail-Schuhe.', '07:45 Materialkontrolle · 09:00 Start am Steg · 13:00 Gemeinsamer Abschluss.'),
(3, 'fr_ch', 'Circuit Binational SwimRun 2026', 'Défi d''endurance alternant natation en eau libre dans le lac Rupanco et sentiers andins.', 920, 24.50, 'Élevée', 'Combinaison SwimRun, bouée de sécurité, bonnet haute visibilité et chaussures de trail.', '07:45 Contrôle matériel · 09:00 Départ ponton · 13:00 Clôture binationale.'),

-- NAF 2026
(4, 'es', 'Natación en Aguas Frías (NAF) 2026', 'Travesía de aguas abiertas en el sur de Chile con protocolos de seguridad térmica y embarcaciones de apoyo.', 0, 5.00, 'Media', 'Gorro silicona oficial, boya personal obligatoria; categoría con y sin neopreno.', '08:45 Control médico · 10:00 Largada 5K · 12:00 Zona de recuperación térmica.'),
(4, 'en', 'Cold Water Swimming (NAF) 2026', 'Open cold-water crossing in southern Chile with thermal safety protocols and support kayaks.', 0, 5.00, 'Medium', 'Official swim cap, mandatory tow buoy; wetsuit and skins categories.', '08:45 Medical check · 10:00 5K Start · 12:00 Thermal recovery zone.'),
(4, 'de_ch', 'Kaltwasserschwimmen (NAF) 2026', 'Freiwasser-Überquerung in Südchile mit strengen Kälteschutz-Protokollen und Begleitbooten.', 0, 5.00, 'Mittel', 'Offizielle Badekappe, Sicherheitsboje Pflicht; mit oder ohne Neopren.', '08:45 Medizincheck · 10:00 Start 5K · 12:00 Aufwärmzone.'),
(4, 'fr_ch', 'Nage en Eaux Froides (NAF) 2026', 'Traversée en eau libre dans le sud du Chili avec protocole de sécurité thermique.', 0, 5.00, 'Moyenne', 'Bonnet officiel, bouée obligatoire ; catégories avec ou sans combinaison.', '08:45 Contrôle médical · 10:00 Départ 5K · 12:00 Zone de récupération.'),

-- Ediciones históricas 2025-2026 (para cálculo de km y D+ acumulados)
(5, 'es', 'Conquista Volcán Osorno (CVO) 2026', 'Edición 2026 alrededor del Volcán Osorno.', 2150, 82.00, 'Alta / Épica', 'Casco y kit de reparación.', '08:00 Largada Las Cascadas.'),
(6, 'es', 'Conquista Volcán Osorno (CVO) 2025', 'Edición 2025 alrededor del Volcán Osorno.', 2150, 82.00, 'Alta / Épica', 'Casco y kit de reparación.', '08:00 Largada Las Cascadas.'),
(7, 'es', 'Antillanca Trail Run 2025', 'Edición 2025 en cráteres de Antillanca.', 1850, 32.00, 'Media-Alta', 'Cortaviento y manta térmica.', '07:30 Largada Refugio Antillanca.'),
(8, 'es', 'Natación en Aguas Frías (NAF) 2025', 'Edición 2025 en Lago Rupanco.', 0, 5.00, 'Media', 'Boya y gorro oficial.', '10:00 Largada Playa El Islote.'),
(9, 'es', 'Circuito Binacional SwimRun 2025', 'Edición 2025 Lago Rupanco.', 920, 24.50, 'Alta', 'Neopreno y boya.', '09:00 Largada Muelle Rupanco.');

-- 5. Corredores de prueba (incluye Cuadro de Honor, extranjeros, cumpleañero y sin consentimiento)
INSERT INTO `corredores` (`id`, `nombre_completo`, `rut_pasaporte`, `email`, `telefono`, `fecha_nacimiento`, `genero`, `pais`, `ciudad`, `disciplina_preferida_id`, `consentimiento_avisos`, `total_carreras`, `cuadro_honor`) VALUES
(1, 'Carlos Muñoz', '16.482.910-3', 'carlos.munoz@osorno.cl', '+56 9 8412 3301', '1988-12-02', 'M', 'Chile', 'Osorno', 1, 1, 8, 1),
(2, 'Rodrigo Soto', '17.204.511-K', 'rodrigo.soto@surtrail.cl', '+56 9 9120 4488', '1990-05-14', 'M', 'Chile', 'Osorno', 2, 1, 6, 1),
(3, 'Martín Gómez', 'ARG-34918201', 'martin.gomez@bariloche.ar', '+54 9 294 455 1122', '1986-09-21', 'M', 'Argentina', 'Bariloche', 4, 1, 4, 0),
(4, 'Lukas Weber', 'DE-99284110', 'lukas.weber@munich-outdoor.de', '+49 170 4481920', '1992-03-11', 'M', 'Alemania', 'Múnich', 1, 1, 3, 0),
(5, 'Elena Meier', 'CH-88412033', 'elena.meier@zurich-swim.ch', '+41 79 331 8840', '1994-12-04', 'F', 'Suiza', 'Zúrich', 3, 1, 2, 0),
(6, 'Valentina Paredes', '18.902.314-7', 'valentina.paredes@puertovaras.cl', '+56 9 7731 0092', '1993-07-19', 'F', 'Chile', 'Puerto Varas', 2, 0, 3, 0),
(7, 'Sofía Herrera', '19.334.120-1', 'sofia.herrera@valdivia.cl', '+56 9 6540 2219', '1996-11-08', 'F', 'Chile', 'Valdivia', 3, 1, 5, 1),
(8, 'Diego Alarcón', '15.882.441-9', 'diego.alarcon@frutillar.cl', '+56 9 8201 7741', '1984-04-28', 'M', 'Chile', 'Frutillar', 1, 1, 2, 0);

-- 6. Participaciones y resultados oficiales
INSERT INTO `participaciones_resultados` (`corredor_id`, `evento_id`, `dorsal`, `categoria`, `tiempo_oficial`, `posicion_general`, `posicion_categoria`, `estado`) VALUES
-- Carlos Muñoz (8 carreras -> Cuadro de Honor)
(1, 5, 'CVO-104', 'Máster A Varones', '03:42:18', 12, 3, 'finalizado'),
(1, 6, 'CVO-088', 'Máster A Varones', '03:51:04', 18, 4, 'finalizado'),
(1, 2, 'ANT-211', 'Trail 32K Varones', NULL, NULL, NULL, 'inscrito'),
(1, 7, 'ANT-102', 'Trail 32K Varones', '03:18:45', 22, 5, 'finalizado'),
(1, 4, 'NAF-045', '5K Neopreno', '01:14:30', 15, 4, 'finalizado'),
(1, 8, 'NAF-039', '5K Neopreno', '01:17:12', 19, 6, 'finalizado'),
(1, 3, 'SWR-077', 'Individual Varones', NULL, NULL, NULL, 'inscrito'),
(1, 9, 'SWR-061', 'Individual Varones', '02:58:10', 9, 2, 'finalizado'),
-- Rodrigo Soto (6 carreras -> Cuadro de Honor)
(2, 5, 'CVO-215', 'Elite Varones', '03:29:50', 6, 4, 'finalizado'),
(2, 6, 'CVO-190', 'Elite Varones', '03:34:11', 8, 5, 'finalizado'),
(2, 7, 'ANT-014', 'Trail 32K Varones', '02:49:33', 4, 2, 'finalizado'),
(2, 2, 'ANT-009', 'Trail 32K Varones', NULL, NULL, NULL, 'inscrito'),
(2, 8, 'NAF-090', '5K Neopreno', '01:19:45', 24, 8, 'finalizado'),
(2, 9, 'SWR-018', 'Individual Varones', '02:51:20', 5, 3, 'finalizado'),
-- Martín Gómez (Bariloche)
(3, 3, 'SWR-102', 'Binacional Varones', NULL, NULL, NULL, 'inscrito'),
(3, 9, 'SWR-044', 'Binacional Varones', '03:04:12', 14, 4, 'finalizado'),
(3, 5, 'CVO-308', 'Máster A Varones', '04:01:22', 31, 9, 'finalizado'),
(3, 7, 'ANT-145', 'Trail 32K Varones', '03:25:09', 27, 7, 'finalizado'),
-- Lukas Weber (Múnich)
(4, 1, 'CVO-412', 'Internacional MTB', NULL, NULL, NULL, 'inscrito'),
(4, 5, 'CVO-401', 'Internacional MTB', '03:48:05', 16, 2, 'finalizado'),
(4, 7, 'ANT-188', 'Trail 32K Varones', '03:11:40', 17, 4, 'finalizado'),
-- Elena Meier (Zúrich)
(5, 4, 'NAF-012', '5K Sin Neopreno', '01:08:55', 7, 1, 'finalizado'),
(5, 3, 'SWR-029', 'Individual Damas', NULL, NULL, NULL, 'inscrito'),
-- Valentina Paredes (sin consentimiento activo)
(6, 7, 'ANT-055', 'Trail 32K Damas', '03:22:14', 19, 3, 'finalizado'),
(6, 5, 'CVO-280', 'Damas General', '04:18:40', 44, 6, 'finalizado'),
(6, 2, 'ANT-062', 'Trail 32K Damas', NULL, NULL, NULL, 'inscrito'),
-- Sofía Herrera (5 carreras -> Cuadro de Honor)
(7, 4, 'NAF-008', '5K Neopreno', '01:06:20', 4, 1, 'finalizado'),
(7, 8, 'NAF-011', '5K Neopreno', '01:09:10', 6, 2, 'finalizado'),
(7, 9, 'SWR-033', 'Individual Damas', '03:09:44', 16, 2, 'finalizado'),
(7, 5, 'CVO-177', 'Damas General', '04:05:11', 35, 4, 'finalizado'),
(7, 7, 'ANT-081', 'Trail 32K Damas', '03:19:50', 23, 4, 'finalizado'),
-- Diego Alarcón
(8, 5, 'CVO-350', 'Máster B Varones', '04:12:00', 40, 11, 'finalizado'),
(8, 6, 'CVO-312', 'Máster B Varones', '04:20:18', 48, 14, 'finalizado');

-- 7. Bandeja de Importaciones CSV (Duplicados pendientes de revisión humana)
INSERT INTO `importaciones_staging` (`archivo_origen`, `fuente`, `nombre_completo`, `rut_pasaporte`, `email`, `telefono`, `pais`, `genero`, `fecha_nacimiento`, `evento_nombre`, `dorsal`, `categoria`, `tiempo_oficial`, `corredor_sugerido_id`, `motivo_coincidencia`, `estado`) VALUES
('welcu_cvo_2027_lote1.csv', 'Welcu', 'Carlos Munoz', '16.482.910-3', 'carlos.munoz@osorno.cl', '+56 9 8412 3301', 'Chile', 'M', '1988-12-02', 'Conquista Volcán Osorno (CVO) 2027', 'CVO-105', 'Máster A Varones', NULL, 1, 'Coincidencia exacta de RUT/Pasaporte y Email', 'pendiente'),
('crono_antillanca_2026.csv', 'Cronometraje Instantáneo', 'Martin Gomez', 'ARG-34918201', 'mgomez.trail@gmail.com', '+54 9 294 455 1122', 'Argentina', 'M', '1986-09-21', 'Antillanca Trail Run 2026', 'ANT-240', 'Trail 32K Varones', NULL, 3, 'Coincidencia exacta de Pasaporte (email distinto)', 'pendiente'),
('welcu_cvo_2027_lote1.csv', 'Welcu', 'Matías Riquelme', '20.114.892-5', 'matias.riquelme@puertooctay.cl', '+56 9 9431 2010', 'Chile', 'M', '1998-06-15', 'Conquista Volcán Osorno (CVO) 2027', 'CVO-488', 'Sub-29 Varones', NULL, NULL, 'Atleta nuevo sin coincidencias previas', 'pendiente');

-- 8. Sostenibilidad (Impacto EDS®) y Comercios Locales Aliados
INSERT INTO `sostenibilidad_eds` (`tipo`, `titulo`, `subtitulo`, `categoria`, `localidad`, `descripcion`, `metrica_valor`, `metrica_unidad`, `contacto_web`, `activo`) VALUES
('indicador', '5X Impacto EDS®', 'Modelo de Eventos Deportivos Sostenibles', 'Impacto Regional', 'Región de Los Lagos', 'Por cada peso invertido en organización se generan 5x de retorno directo en economía local, turismo responsable y conservación.', '5X', 'Retorno Local EDS', NULL, 1),
('indicador', '94% Residuos Valorizados', 'Cero plástico de un solo uso en hidratación', 'Gestión Ambiental', 'Volcán Osorno y Antillanca', 'Puntos de hidratación con vasos reutilizables, compostaje orgánico y trazabilidad completa post-carrera.', '94%', 'Reciclaje / Compost', NULL, 1),
('indicador', '100% Avisos Digitales', 'Eliminación de folletería impresa y fichas en papel', 'Huella Cero Papel', 'Plataforma Conquista', 'Fichas técnicas multi-idioma, dorsales digitales y avisos climáticos enviados directamente por canal autorizado.', '100%', 'Digitalización', NULL, 1),
('indicador', '18 Comercios Aliados', 'Red de emprendedores del sur de Chile', 'Comunidad Local', 'Puyehue · Puerto Octay · Osorno', 'Hospedajes familiares, cafeterías artesanales y guías certificados de cicloturismo integrados a cada fecha.', '18', 'Pymes Locales', NULL, 1),

('comercio', 'Café Volcán & Grano', 'Cafetería de Especialidad y Repostería Sureña', 'Cafetería Artesanal', 'Puerto Octay', 'Desayunos energéticos pre-carrera desde las 06:00 hrs para corredores y acompañantes en Las Cascadas.', '15% DCTO', 'Con dorsal CVO', 'https://instagram.com/cafevolcanoctay', 1),
('comercio', 'Refugio Bosques de Puyehue', 'Cabañas Sustentables y Tinajas Termales', 'Hospedaje Aliado', 'Puyehue', 'Alojamiento certificado a 18 km de Antillanca con guarda-bicicletas seguro y desayuno temprano.', '20% DCTO', 'Corredores Antillanca', 'https://refugiopuyehue.cl', 1),
('comercio', 'Patagonia Bike & Trail Guides', 'Rutas Guiadas de Cicloturismo y Reconocimiento', 'Guías Locales', 'Osorno', 'Salidas guiadas en español, inglés y alemán para reconocimiento de circuito CVO y Ruta Interlagos.', 'Certificado', 'Sernatur / EDS', 'https://patagoniabikeguides.cl', 1),
('comercio', 'Tostaduría Lago Llanquihue', 'Nutrición Natural y Barritas de Avena Local', 'Alimentación', 'Puerto Octay', 'Proveedores oficiales de snacks naturales biodegradables en los puntos de abastecimiento.', 'Cero Plástico', 'Envase compostable', 'https://tostaduriallanquihue.cl', 1);

-- 9. Avisos segmentados de ejemplo
INSERT INTO `avisos_enviados` (`admin_id`, `asunto`, `mensaje`, `filtro_disciplina`, `filtro_pais`, `filtro_min_carreras`, `total_destinatarios`, `bloqueados_sin_consentimiento`) VALUES
(1, 'Preventa exclusiva Cuadro de Honor — CVO 2027', 'Hola atleta histórico, ya está habilitada la preventa preferencial para nuestra edición 2027 en Las Cascadas.', 'MTB / CVO', 'Todos', 5, 2, 0),
(1, 'Recordatorio equipamiento obligatorio Antillanca Trail', 'Debido al pronóstico de viento en cumbre, recuerda llevar cortaviento impermeable 10.000mm.', 'Antillanca Trail', 'Todos', 0, 1, 1);

-- 10. Mensajes de contacto iniciales
INSERT INTO `mensajes_contacto` (`nombre`, `email`, `categoria`, `pais`, `mensaje`, `estado`) VALUES
('Klaus Zimmermann', 'klaus.z@alpen-trail.ch', 'turista_internacional', 'Suiza', 'Hola Omar, viajamos 4 corredores desde Zúrich para CVO 2027. ¿Tienen convenio de arriendo de bicicletas gravel en Osorno?', 'nuevo'),
('Panadería Artesanal El Lago', 'contacto@panaderiaellago.cl', 'comercio_local', 'Chile', 'Queremos sumarnos a la red de comercios locales EDS para la fecha de Lago Rupanco.', 'en_revision');
