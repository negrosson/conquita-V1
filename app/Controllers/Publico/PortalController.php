<?php
/**
 * Controlador del Portal Público (Corredores y Turistas Internacionales)
 */

declare(strict_types=1);

class PortalController
{
    public function __construct(
        private PDO $db,
        private OtpAuthService $otpService
    ) {}

    public function setPreferencias(): void
    {
        if (isset($_GET['lang']) && in_array($_GET['lang'], ['es', 'de_ch', 'fr_ch', 'en'], true)) {
            $_SESSION['lang'] = $_GET['lang'];
        }
        if (isset($_GET['currency']) && in_array($_GET['currency'], ['CLP', 'USD', 'EUR', 'ARS'], true)) {
            $_SESSION['currency'] = $_GET['currency'];
        }
        $referer = $_SERVER['HTTP_REFERER'] ?? base_url('/');
        header('Location: ' . $referer);
        exit;
    }

    public function eventos(): void
    {
        $lang = current_lang();
        $disciplinaSlug = trim($_GET['disciplina'] ?? 'todos');

        $disciplinas = $this->db->query('SELECT * FROM disciplinas ORDER BY id ASC')->fetchAll();

        $sql = "
            SELECT
                e.*,
                d.slug AS disciplina_slug,
                d.nombre AS disciplina_nombre,
                d.color_badge,
                COALESCE(tr.titulo, e.nombre) AS tr_titulo,
                COALESCE(tr.descripcion, 'Circuito oficial Conquista Chile en la Región de Los Lagos.') AS tr_descripcion,
                COALESCE(tr.altimetria_m, 0) AS altimetria_m,
                COALESCE(tr.distancia_km, 0) AS distancia_km,
                COALESCE(tr.dificultad, 'Media') AS dificultad,
                COALESCE(tr.equipamiento_obligatorio, 'Equipamiento estándar de seguridad outdoor.') AS equipamiento_obligatorio,
                COALESCE(tr.itinerario_guia, 'Largada oficial según ficha técnica.') AS itinerario_guia
            FROM eventos e
            INNER JOIN disciplinas d ON d.id = e.disciplina_id
            LEFT JOIN evento_traducciones tr ON tr.evento_id = e.id AND tr.idioma = ?
            WHERE e.edicion_anio >= 2026
        ";

        $params = [$lang];
        if ($disciplinaSlug !== 'todos' && $disciplinaSlug !== '') {
            $sql .= ' AND d.slug = ?';
            $params[] = $disciplinaSlug;
        }
        $sql .= ' ORDER BY e.destacado DESC, e.fecha_evento ASC';

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        $eventos = $stmt->fetchAll();

        render_view('publico/eventos', [
            'title'           => 'Eventos 2026–2027 — Conquista Chile',
            'activeNav'       => 'eventos',
            'disciplinas'     => $disciplinas,
            'disciplinaSlug'  => $disciplinaSlug,
            'eventos'         => $eventos,
        ]);
    }

    public function resultados(): void
    {
        $q = trim($_GET['q'] ?? '');
        $edicion = trim($_GET['edicion'] ?? '');
        $disciplina = trim($_GET['disciplina'] ?? '');
        $eventoId = (int) ($_GET['evento_id'] ?? 0);

        $sql = "
            SELECT
                pr.*,
                c.id AS corredor_id,
                c.nombre_completo,
                c.pais,
                c.ciudad,
                c.cuadro_honor,
                c.total_carreras,
                e.id AS evento_id,
                e.nombre AS evento_nombre,
                e.edicion_anio,
                d.nombre AS disciplina_nombre,
                d.slug AS disciplina_slug,
                COALESCE(tr.distancia_km, 0) AS distancia_km
            FROM participaciones_resultados pr
            INNER JOIN corredores c ON c.id = pr.corredor_id
            INNER JOIN eventos e ON e.id = pr.evento_id
            INNER JOIN disciplinas d ON d.id = e.disciplina_id
            LEFT JOIN evento_traducciones tr ON tr.evento_id = e.id AND tr.idioma = 'es'
            WHERE 1=1
        ";
        $params = [];

        if ($q !== '') {
            $sql .= ' AND (c.nombre_completo LIKE ? OR pr.dorsal LIKE ? OR pr.categoria LIKE ?)';
            $like = '%' . $q . '%';
            $params[] = $like;
            $params[] = $like;
            $params[] = $like;
        }
        if ($edicion !== '') {
            $sql .= ' AND e.edicion_anio = ?';
            $params[] = (int) $edicion;
        }
        if ($disciplina !== '') {
            $sql .= ' AND d.slug = ?';
            $params[] = $disciplina;
        }
        if ($eventoId > 0) {
            $sql .= ' AND e.id = ?';
            $params[] = $eventoId;
        }

        $sql .= ' ORDER BY e.edicion_anio DESC, (pr.posicion_general IS NULL) ASC, pr.posicion_general ASC LIMIT 80';

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        $resultados = $stmt->fetchAll();

        // Mejor tiempo (segundos) por evento para calcular Gap al líder
        $leaderByEvent = [];
        foreach ($resultados as $row) {
            $sec = time_to_seconds($row['tiempo_oficial']);
            if ($row['estado'] === 'finalizado' && $sec !== null) {
                $eid = (int) $row['evento_id'];
                if (!isset($leaderByEvent[$eid]) || $sec < $leaderByEvent[$eid]) {
                    $leaderByEvent[$eid] = $sec;
                }
            }
        }

        // Top 3 para Podio visual
        $finalistas = array_values(array_filter(
            $resultados,
            fn($r) => $r['estado'] === 'finalizado' && $r['posicion_general'] !== null
        ));
        usort($finalistas, fn($a, $b) => (int) $a['posicion_general'] <=> (int) $b['posicion_general']);
        $podio = array_slice($finalistas, 0, 3);

        // Telemetría rápida
        $paisesUnicos = array_values(array_unique(array_column($resultados, 'pais')));
        $honorCount = count(array_unique(array_map(
            fn($r) => $r['corredor_id'],
            array_filter($resultados, fn($r) => (int) $r['cuadro_honor'] === 1)
        )));
        $mejorTiempoGlobal = null;
        foreach ($finalistas as $f) {
            if (!empty($f['tiempo_oficial'])) {
                $mejorTiempoGlobal = $f['tiempo_oficial'];
                break;
            }
        }

        $disciplinas = $this->db->query('SELECT * FROM disciplinas ORDER BY id ASC')->fetchAll();
        $ediciones = $this->db->query('SELECT DISTINCT edicion_anio FROM eventos ORDER BY edicion_anio DESC')->fetchAll();
        $eventosChips = $this->db->query(
            'SELECT e.id, e.nombre, e.edicion_anio, COUNT(pr.id) AS total_reg
             FROM eventos e
             INNER JOIN participaciones_resultados pr ON pr.evento_id = e.id
             GROUP BY e.id, e.nombre, e.edicion_anio
             ORDER BY e.fecha_evento DESC LIMIT 6'
        )->fetchAll();

        render_view('publico/resultados', [
            'title'             => 'Resultados Oficiales — Conquista Chile',
            'activeNav'         => 'resultados',
            'resultados'        => $resultados,
            'podio'             => $podio,
            'leaderByEvent'     => $leaderByEvent,
            'paisesUnicos'      => $paisesUnicos,
            'honorCount'        => $honorCount,
            'totalFinalistas'   => count($finalistas),
            'mejorTiempoGlobal' => $mejorTiempoGlobal,
            'disciplinas'       => $disciplinas,
            'ediciones'         => $ediciones,
            'eventosChips'      => $eventosChips,
            'q'                 => $q,
            'edicion'           => $edicion,
            'disciplina'        => $disciplina,
            'eventoId'          => $eventoId,
        ]);
    }

    public function atleta(): void
    {
        $id = (int) ($_GET['id'] ?? 0);
        if ($id <= 0) {
            redirect_to('/resultados');
        }

        $stmt = $this->db->prepare(
            'SELECT c.id, c.nombre_completo, c.pais, c.ciudad, c.total_carreras, c.cuadro_honor,
                    d.nombre AS disciplina_nombre, d.slug AS disciplina_slug
             FROM corredores c
             LEFT JOIN disciplinas d ON d.id = c.disciplina_preferida_id
             WHERE c.id = ? LIMIT 1'
        );
        $stmt->execute([$id]);
        $atleta = $stmt->fetch();

        if (!$atleta) {
            http_response_code(404);
            render_view('publico/404', ['title' => 'Atleta no encontrado', 'activeNav' => 'resultados']);
            return;
        }

        $pStmt = $this->db->prepare(
            'SELECT pr.*, e.nombre AS evento_nombre, e.edicion_anio, e.fecha_evento, e.lugar,
                    d.nombre AS disciplina_nombre, d.slug AS disciplina_slug,
                    COALESCE(tr.distancia_km, 0) AS distancia_km,
                    COALESCE(tr.altimetria_m, 0) AS altimetria_m
             FROM participaciones_resultados pr
             INNER JOIN eventos e ON e.id = pr.evento_id
             INNER JOIN disciplinas d ON d.id = e.disciplina_id
             LEFT JOIN evento_traducciones tr ON tr.evento_id = e.id AND tr.idioma = "es"
             WHERE pr.corredor_id = ?
             ORDER BY e.fecha_evento DESC'
        );
        $pStmt->execute([$id]);
        $participaciones = $pStmt->fetchAll();

        $finalizadas = array_filter($participaciones, fn($p) => $p['estado'] === 'finalizado');
        $posiciones = array_filter(array_column($finalizadas, 'posicion_general'), fn($v) => $v !== null);
        $mejorPosicion = !empty($posiciones) ? min($posiciones) : null;

        render_view('publico/atleta', [
            'title'           => $atleta['nombre_completo'] . ' — Ficha Deportiva',
            'activeNav'       => 'resultados',
            'atleta'          => $atleta,
            'participaciones' => $participaciones,
            'totalFinalizadas'=> count($finalizadas),
            'mejorPosicion'   => $mejorPosicion,
        ]);
    }

    public function historial(): void
    {
        $demoOtp = null;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $action = $_POST['action'] ?? '';

            if ($action === 'request_otp') {
                $email = trim($_POST['email'] ?? '');
                $res = $this->otpService->generateOtp($email);
                if ($res['ok']) {
                    $_SESSION['otp_pending_email'] = $res['email'];
                    $demoOtp = $res['codigo'];
                    set_flash('success', 'Código OTP generado para ' . $res['email'] . '.');
                } else {
                    set_flash('error', $res['error']);
                }
            } elseif ($action === 'verify_otp') {
                $email = trim($_POST['email'] ?? ($_SESSION['otp_pending_email'] ?? ''));
                $codigo = trim($_POST['codigo'] ?? '');
                $res = $this->otpService->verifyOtp($email, $codigo);
                if ($res['ok']) {
                    unset($_SESSION['otp_pending_email']);
                    set_flash('success', 'Acceso verificado. Bienvenido a tu Pasaporte Conquista.');
                    redirect_to('/historial');
                } else {
                    set_flash('error', $res['error']);
                }
            } elseif ($action === 'toggle_consent' && !empty($_SESSION['corredor_id'])) {
                $nuevo = isset($_POST['consentimiento']) ? 1 : 0;
                $stmt = $this->db->prepare('UPDATE corredores SET consentimiento_avisos = ?, fecha_consentimiento = NOW() WHERE id = ?');
                $stmt->execute([$nuevo, (int) $_SESSION['corredor_id']]);
                set_flash('success', $nuevo ? 'Consentimiento de avisos activado.' : 'Consentimiento revocado. No recibirás avisos promocionales.');
                redirect_to('/historial');
            } elseif ($action === 'logout_runner') {
                unset($_SESSION['corredor_id'], $_SESSION['otp_pending_email']);
                redirect_to('/historial');
            }
        }

        $corredor = null;
        $participaciones = [];
        $stats = [
            'km_totales'     => 0.0,
            'desnivel_total' => 0,
            'mejor_pos'      => null,
            'proxima'        => null,
            'disciplinas'    => [],
        ];

        if (!empty($_SESSION['corredor_id'])) {
            $cStmt = $this->db->prepare(
                'SELECT c.*, d.nombre AS disciplina_nombre, d.slug AS disciplina_slug
                 FROM corredores c
                 LEFT JOIN disciplinas d ON d.id = c.disciplina_preferida_id
                 WHERE c.id = ? LIMIT 1'
            );
            $cStmt->execute([(int) $_SESSION['corredor_id']]);
            $corredor = $cStmt->fetch() ?: null;

            if ($corredor) {
                $pStmt = $this->db->prepare(
                    'SELECT pr.*, e.nombre AS evento_nombre, e.edicion_anio, e.fecha_evento, e.lugar,
                            d.nombre AS disciplina_nombre, d.slug AS disciplina_slug,
                            COALESCE(tr.distancia_km, 0) AS distancia_km,
                            COALESCE(tr.altimetria_m, 0) AS altimetria_m
                     FROM participaciones_resultados pr
                     INNER JOIN eventos e ON e.id = pr.evento_id
                     INNER JOIN disciplinas d ON d.id = e.disciplina_id
                     LEFT JOIN evento_traducciones tr ON tr.evento_id = e.id AND tr.idioma = "es"
                     WHERE pr.corredor_id = ?
                     ORDER BY e.fecha_evento DESC'
                );
                $pStmt->execute([(int) $corredor['id']]);
                $participaciones = $pStmt->fetchAll();

                foreach ($participaciones as $p) {
                    $stats['disciplinas'][] = $p['disciplina_slug'];
                    if ($p['estado'] === 'finalizado') {
                        $stats['km_totales'] += (float) $p['distancia_km'];
                        $stats['desnivel_total'] += (int) $p['altimetria_m'];
                        if ($p['posicion_general'] !== null) {
                            $pos = (int) $p['posicion_general'];
                            if ($stats['mejor_pos'] === null || $pos < $stats['mejor_pos']) {
                                $stats['mejor_pos'] = $pos;
                            }
                        }
                    } elseif ($p['estado'] === 'inscrito' && $stats['proxima'] === null) {
                        $stats['proxima'] = $p;
                    }
                }
                $stats['disciplinas'] = array_unique($stats['disciplinas']);
            }
        }

        // Correos de ejemplo para probar rápido el modo demo local
        $demoCorreos = $this->db->query('SELECT nombre_completo, email, total_carreras FROM corredores ORDER BY total_carreras DESC LIMIT 5')->fetchAll();

        render_view('publico/historial', [
            'title'           => 'Pasaporte del Corredor — Conquista Chile',
            'activeNav'       => 'historial',
            'corredor'        => $corredor,
            'participaciones' => $participaciones,
            'stats'           => $stats,
            'pendingEmail'    => $_SESSION['otp_pending_email'] ?? '',
            'demoOtp'         => $demoOtp,
            'demoCorreos'     => $demoCorreos,
        ]);
    }

    public function sostenibilidad(): void
    {
        $indicadores = $this->db->query("SELECT * FROM sostenibilidad_eds WHERE tipo = 'indicador' AND activo = 1 ORDER BY id ASC")->fetchAll();
        $comercios = $this->db->query("SELECT * FROM sostenibilidad_eds WHERE tipo = 'comercio' AND activo = 1 ORDER BY id ASC")->fetchAll();

        render_view('publico/sostenibilidad', [
            'title'       => 'Sostenibilidad e Impacto EDS® — Conquista Chile',
            'activeNav'   => 'sostenibilidad',
            'indicadores' => $indicadores,
            'comercios'   => $comercios,
        ]);
    }

    public function contacto(): void
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $nombre = trim($_POST['nombre'] ?? '');
            $email = trim($_POST['email'] ?? '');
            $categoria = $_POST['categoria'] ?? 'dorsal_inscripcion';
            $pais = trim($_POST['pais'] ?? 'Chile');
            $mensaje = trim($_POST['mensaje'] ?? '');

            $validCats = ['dorsal_inscripcion', 'turista_internacional', 'comercio_local', 'auspicios'];
            if (!in_array($categoria, $validCats, true)) {
                $categoria = 'dorsal_inscripcion';
            }

            if ($nombre === '' || $email === '' || $mensaje === '') {
                set_flash('error', 'Por favor completa tu nombre, correo y mensaje.');
            } else {
                $stmt = $this->db->prepare(
                    'INSERT INTO mensajes_contacto (nombre, email, categoria, pais, mensaje) VALUES (?, ?, ?, ?, ?)'
                );
                $stmt->execute([$nombre, $email, $categoria, $pais ?: 'Chile', $mensaje]);
                set_flash('success', 'Mensaje recibido y guardado en Plataforma Conquista. El equipo de Omar te responderá pronto.');
                redirect_to('/contacto');
            }
        }

        render_view('publico/contacto', [
            'title'     => 'Contacto — Conquista Chile',
            'activeNav' => 'contacto',
        ]);
    }
}
