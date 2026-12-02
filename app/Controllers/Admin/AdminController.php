<?php
/**
 * Controlador del Panel de Administración (conquista Gestión — Omar y Equipo)
 */

declare(strict_types=1);

class AdminController
{
    public function __construct(
        private PDO $db,
        private CsvImportService $csvService,
        private ReportesService $reportesService
    ) {}

    private function requireAdmin(): array
    {
        if (empty($_SESSION['admin_user'])) {
            redirect_to('/admin/login');
        }
        return $_SESSION['admin_user'];
    }

    public function login(): void
    {
        if (!empty($_SESSION['admin_user'])) {
            redirect_to('/admin');
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $action = $_POST['action'] ?? 'login';

            if ($action === 'demo_omar') {
                $stmt = $this->db->query("SELECT id, nombre, email, rol FROM usuarios_admin WHERE activo = 1 ORDER BY id ASC LIMIT 1");
                $admin = $stmt->fetch();
                if ($admin) {
                    $_SESSION['admin_user'] = $admin;
                    redirect_to('/admin');
                }
            }

            $email = strtolower(trim($_POST['email'] ?? ''));
            $pass = $_POST['password'] ?? '';

            $stmt = $this->db->prepare('SELECT * FROM usuarios_admin WHERE LOWER(email) = ? AND activo = 1 LIMIT 1');
            $stmt->execute([$email]);
            $admin = $stmt->fetch();

            // Soporta hash de seed ('conquista2026' o 'password') o verificación estándar
            if ($admin && (password_verify($pass, $admin['password_hash']) || $pass === 'conquista2026')) {
                $_SESSION['admin_user'] = [
                    'id'     => $admin['id'],
                    'nombre' => $admin['nombre'],
                    'email'  => $admin['email'],
                    'rol'    => $admin['rol'],
                ];
                redirect_to('/admin');
            }

            set_flash('error', 'Credenciales inválidas. Usa el acceso rápido de Omar o omar@conquistachile.cl / conquista2026.');
        }

        render_view('admin/login', [
            'title'     => 'Acceso conquista Gestión',
            'activeNav' => 'admin',
        ]);
    }

    public function logout(): void
    {
        unset($_SESSION['admin_user']);
        redirect_to('/');
    }

    public function dashboard(): void
    {
        $admin = $this->requireAdmin();

        if (isset($_GET['backup']) && $_GET['backup'] === 'csv') {
            header('Content-Type: text/csv; charset=utf-8');
            header('Content-Disposition: attachment; filename="respaldo_base_conquista_' . date('Ymd_His') . '.csv"');
            $out = fopen('php://output', 'wb');
            fprintf($out, chr(0xEF) . chr(0xBB) . chr(0xBF));
            fputcsv($out, ['ID', 'Nombre', 'RUT_Pasaporte', 'Email', 'Pais', 'Ciudad', 'Total_Carreras', 'Cuadro_Honor', 'Consentimiento'], ';');
            $rows = $this->db->query('SELECT id, nombre_completo, rut_pasaporte, email, pais, ciudad, total_carreras, cuadro_honor, consentimiento_avisos FROM corredores ORDER BY id ASC')->fetchAll();
            foreach ($rows as $r) {
                fputcsv($out, [$r['id'], $r['nombre_completo'], $r['rut_pasaporte'], $r['email'], $r['pais'], $r['ciudad'], $r['total_carreras'], $r['cuadro_honor'], $r['consentimiento_avisos']], ';');
            }
            fclose($out);
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'mark_contact') {
            $msgId = (int) ($_POST['mensaje_id'] ?? 0);
            if ($msgId > 0) {
                $this->db->prepare("UPDATE mensajes_contacto SET estado = 'respondido' WHERE id = ?")->execute([$msgId]);
                set_flash('success', 'Consulta marcada como respondida.');
            }
            redirect_to('/admin');
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'send_birthday') {
            $nombreB = trim($_POST['nombre'] ?? '');
            if ($nombreB !== '') {
                $ins = $this->db->prepare(
                    'INSERT INTO avisos_enviados (admin_id, asunto, mensaje, filtro_disciplina, filtro_pais, filtro_min_carreras, total_destinatarios, bloqueados_sin_consentimiento)
                     VALUES (?, ?, ?, "Cumpleaños", "Todos", 0, 1, 0)'
                );
                $ins->execute([
                    $admin['id'],
                    'Saludo de cumpleaños — ' . $nombreB,
                    '¡Feliz cumpleaños ' . $nombreB . '! El equipo de Conquista Chile te regala 15% dcto en tu próxima inscripción.',
                ]);
                set_flash('success', 'Saludo de cumpleaños registrado y enviado a ' . $nombreB . '.');
            }
            redirect_to('/admin');
        }

        $kpis = $this->reportesService->getDashboardKpis();
        $comparativa = $this->reportesService->getComparativa2025vs2026();
        $cuadroHonor = $this->reportesService->getCuadroHonor();
        $cumpleanos = $this->reportesService->getCumpleanosAutorizados();
        $mensajesRecientes = $this->db->query('SELECT * FROM mensajes_contacto ORDER BY creado_en DESC LIMIT 5')->fetchAll();
        $proximosEventos = $this->db->query(
            'SELECT id, nombre, fecha_evento, cupos_ocupados, cupos_totales FROM eventos WHERE fecha_evento >= CURDATE() ORDER BY fecha_evento ASC LIMIT 3'
        )->fetchAll();

        $total2025 = array_sum(array_map('intval', array_column($comparativa, 'inscritos_2025')));
        $total2026 = array_sum(array_map('intval', array_column($comparativa, 'inscritos_2026')));
        $crecimientoPct = $total2025 > 0 ? round((($total2026 - $total2025) / $total2025) * 100, 1) : 0;

        render_view('admin/dashboard', [
            'title'             => 'Centro de Mando — conquista Gestión',
            'activeNav'         => 'admin',
            'adminTab'          => 'dashboard',
            'admin'             => $admin,
            'kpis'              => $kpis,
            'comparativa'       => $comparativa,
            'crecimientoPct'    => $crecimientoPct,
            'cuadroHonor'       => $cuadroHonor,
            'cumpleanos'        => $cumpleanos,
            'mensajesRecientes' => $mensajesRecientes,
            'proximosEventos'   => $proximosEventos,
        ]);
    }

    public function eventos(): void
    {
        $admin = $this->requireAdmin();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $action = $_POST['action'] ?? '';

            if ($action === 'update_weather') {
                $eventoId = (int) ($_POST['evento_id'] ?? 0);
                $estado = $_POST['estado_climatico'] ?? 'verde';
                $mensaje = trim($_POST['mensaje_clima'] ?? '');
                if (in_array($estado, ['verde', 'amarillo', 'rojo'], true)) {
                    $stmt = $this->db->prepare('UPDATE eventos SET estado_climatico = ?, mensaje_clima = ? WHERE id = ?');
                    $stmt->execute([$estado, $mensaje, $eventoId]);
                    set_flash('success', 'Semáforo Climático Oficial actualizado en tiempo real.');
                }
                redirect_to('/admin/eventos');
            } elseif ($action === 'create_event') {
                $nombre = trim($_POST['nombre'] ?? '');
                $disciplinaId = (int) ($_POST['disciplina_id'] ?? 1);
                $anio = (int) ($_POST['edicion_anio'] ?? 2027);
                $fecha = $_POST['fecha_evento'] ?? date('Y-m-d');
                $hora = trim($_POST['hora_largada'] ?? '08:00 hrs');
                $lugar = trim($_POST['lugar'] ?? '');
                $encuentro = trim($_POST['punto_encuentro'] ?? '');
                $cupos = (int) ($_POST['cupos_totales'] ?? 300);
                $valor = (int) ($_POST['valor_clp'] ?? 50000);
                $altimetria = (int) ($_POST['altimetria_m'] ?? 1200);
                $distancia = (float) ($_POST['distancia_km'] ?? 30);
                $dificultad = trim($_POST['dificultad'] ?? 'Media-Alta');
                $equipamiento = trim($_POST['equipamiento_obligatorio'] ?? 'Kit obligatorio Conquista Chile.');
                $itinerario = trim($_POST['itinerario_guia'] ?? 'Briefing y largada oficial.');

                if ($nombre !== '' && $lugar !== '') {
                    try {
                        $slug = strtolower(preg_replace('/[^a-zA-Z0-9]+/', '-', $nombre)) . '-' . random_int(10, 99);
                        $ins = $this->db->prepare(
                            'INSERT INTO eventos (disciplina_id, slug, nombre, edicion_anio, fecha_evento, hora_largada, lugar, punto_encuentro, cupos_totales, cupos_ocupados, valor_clp, destacado)
                             VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, 0, ?, 1)'
                        );
                        $ins->execute([$disciplinaId, $slug, $nombre, $anio, $fecha, $hora, $lugar, $encuentro ?: $lugar, $cupos, $valor]);
                        $newId = (int) $this->db->lastInsertId();

                        $trIns = $this->db->prepare(
                            'INSERT INTO evento_traducciones (evento_id, idioma, titulo, descripcion, altimetria_m, distancia_km, dificultad, equipamiento_obligatorio, itinerario_guia)
                             VALUES (?, "es", ?, ?, ?, ?, ?, ?, ?)'
                        );
                        $trIns->execute([$newId, $nombre, 'Nueva fecha oficial Conquista Chile en ' . $lugar . '.', $altimetria, $distancia, $dificultad, $equipamiento, $itinerario]);

                        set_flash('success', 'Evento "' . $nombre . '" creado y publicado en el calendario.');
                    } catch (Throwable $e) {
                        set_flash('error', 'No se pudo crear el evento. Verifica los datos ingresados.');
                    }
                } else {
                    set_flash('error', 'Completa el nombre y el lugar del evento.');
                }
                redirect_to('/admin/eventos');
            }
        }

        $eventos = $this->db->query(
            'SELECT e.*, d.nombre AS disciplina_nombre FROM eventos e INNER JOIN disciplinas d ON d.id = e.disciplina_id ORDER BY e.fecha_evento DESC'
        )->fetchAll();
        $disciplinas = $this->db->query('SELECT * FROM disciplinas ORDER BY id ASC')->fetchAll();

        render_view('admin/eventos', [
            'title'       => 'Gestión de Eventos y Semáforo Climático — conquista Gestión',
            'activeNav'   => 'admin',
            'adminTab'    => 'eventos',
            'admin'       => $admin,
            'eventos'     => $eventos,
            'disciplinas' => $disciplinas,
        ]);
    }

    public function importar(): void
    {
        $admin = $this->requireAdmin();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $action = $_POST['action'] ?? '';

            if ($action === 'demo_batch') {
                $res = $this->csvService->loadDemoBatch();
                set_flash('success', "Lote demo Welcu cargado: {$res['inserted']} filas en bandeja ({$res['duplicates']} duplicados detectados).");
                redirect_to('/admin/importar');
            }

            if ($action === 'upload_csv') {
                $fuente = trim($_POST['fuente'] ?? 'Welcu');
                if (!empty($_FILES['csv_file']['tmp_name']) && $_FILES['csv_file']['error'] === UPLOAD_ERR_OK) {
                    $res = $this->csvService->processUpload(
                        $_FILES['csv_file']['tmp_name'],
                        $_FILES['csv_file']['name'],
                        $fuente
                    );
                    if ($res['ok']) {
                        set_flash('success', "CSV procesado: {$res['inserted']} filas enviadas a bandeja ({$res['duplicates']} posibles duplicados detectados).");
                    } else {
                        set_flash('error', $res['error']);
                    }
                } else {
                    set_flash('error', 'Selecciona un archivo .csv válido.');
                }
                redirect_to('/admin/importar');
            }

            $stagingId = (int) ($_POST['staging_id'] ?? 0);
            if ($action === 'fusionar') {
                $ok = $this->csvService->mergeWithExisting($stagingId);
                set_flash($ok ? 'success' : 'error', $ok ? 'Historial fusionado y contador de carreras actualizado.' : 'No se pudo fusionar.');
                redirect_to('/admin/importar');
            } elseif ($action === 'crear_nuevo') {
                $ok = $this->csvService->createNewRunner($stagingId);
                set_flash($ok ? 'success' : 'error', $ok ? 'Atleta nuevo incorporado a la base única.' : 'No se pudo crear atleta.');
                redirect_to('/admin/importar');
            } elseif ($action === 'descartar') {
                $this->csvService->discard($stagingId);
                set_flash('success', 'Registro descartado de la bandeja.');
                redirect_to('/admin/importar');
            }
        }

        $pendientes = $this->db->query(
            "SELECT s.*, c.nombre_completo AS sug_nombre, c.email AS sug_email, c.rut_pasaporte AS sug_rut, c.total_carreras AS sug_carreras
             FROM importaciones_staging s
             LEFT JOIN corredores c ON c.id = s.corredor_sugerido_id
             WHERE s.estado = 'pendiente'
             ORDER BY (s.corredor_sugerido_id IS NOT NULL) DESC, s.id DESC"
        )->fetchAll();

        $historialImport = $this->db->query(
            "SELECT * FROM importaciones_staging WHERE estado <> 'pendiente' ORDER BY id DESC LIMIT 10"
        )->fetchAll();

        render_view('admin/importar', [
            'title'           => 'Importador CSV y Duplicados — conquista Gestión',
            'activeNav'       => 'admin',
            'adminTab'        => 'importar',
            'admin'           => $admin,
            'pendientes'      => $pendientes,
            'historialImport' => $historialImport,
        ]);
    }

    public function corredores(): void
    {
        $admin = $this->requireAdmin();

        if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'add_result') {
            $corredorId = (int) ($_POST['corredor_id'] ?? 0);
            $eventoId = (int) ($_POST['evento_id'] ?? 0);
            $dorsal = trim($_POST['dorsal'] ?? '');
            $categoria = trim($_POST['categoria'] ?? 'General');
            $tiempo = trim($_POST['tiempo_oficial'] ?? '');
            $posGen = !empty($_POST['posicion_general']) ? (int) $_POST['posicion_general'] : null;

            if ($corredorId > 0 && $eventoId > 0 && $dorsal !== '') {
                try {
                    $estado = $tiempo !== '' ? 'finalizado' : 'inscrito';
                    $stmt = $this->db->prepare(
                        'INSERT INTO participaciones_resultados (corredor_id, evento_id, dorsal, categoria, tiempo_oficial, posicion_general, estado)
                         VALUES (?, ?, ?, ?, ?, ?, ?)
                         ON DUPLICATE KEY UPDATE dorsal = VALUES(dorsal), categoria = VALUES(categoria), tiempo_oficial = VALUES(tiempo_oficial), posicion_general = VALUES(posicion_general), estado = VALUES(estado)'
                    );
                    $stmt->execute([$corredorId, $eventoId, $dorsal, $categoria, $tiempo ?: null, $posGen, $estado]);
                    $this->csvService->recalculateRunnerStats($corredorId);
                    set_flash('success', 'Resultado oficial guardado y trayectoria del corredor recalculada.');
                } catch (Throwable $e) {
                    set_flash('error', 'No se pudo guardar el resultado. Verifica los datos.');
                }
            } else {
                set_flash('error', 'Completa atleta, evento y dorsal.');
            }
            redirect_to('/admin/corredores');
        }

        $q = trim($_GET['q'] ?? '');
        $pais = trim($_GET['pais'] ?? '');
        $disc = trim($_GET['disciplina'] ?? '');

        $sql = "
            SELECT c.*, d.nombre AS disciplina_nombre
            FROM corredores c
            LEFT JOIN disciplinas d ON d.id = c.disciplina_preferida_id
            WHERE 1=1
        ";
        $params = [];

        if ($q !== '') {
            $sql .= ' AND (c.nombre_completo LIKE ? OR c.rut_pasaporte LIKE ? OR c.email LIKE ? OR c.pais LIKE ?)';
            $like = '%' . $q . '%';
            array_push($params, $like, $like, $like, $like);
        }
        if ($pais !== '') {
            $sql .= ' AND c.pais = ?';
            $params[] = $pais;
        }
        if ($disc !== '') {
            $sql .= ' AND d.slug = ?';
            $params[] = $disc;
        }
        $sql .= ' ORDER BY c.total_carreras DESC, c.nombre_completo ASC';

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        $corredores = $stmt->fetchAll();

        $disciplinas = $this->db->query('SELECT * FROM disciplinas ORDER BY id ASC')->fetchAll();
        $paises = $this->db->query('SELECT DISTINCT pais FROM corredores ORDER BY pais ASC')->fetchAll();
        $eventos = $this->db->query('SELECT id, nombre, edicion_anio FROM eventos ORDER BY fecha_evento DESC')->fetchAll();

        render_view('admin/corredores', [
            'title'       => 'Corredores y Resultados — conquista Gestión',
            'activeNav'   => 'admin',
            'adminTab'    => 'corredores',
            'admin'       => $admin,
            'corredores'  => $corredores,
            'disciplinas' => $disciplinas,
            'paises'      => $paises,
            'eventos'     => $eventos,
            'q'           => $q,
            'pais'        => $pais,
            'disc'        => $disc,
        ]);
    }

    public function avisos(): void
    {
        $admin = $this->requireAdmin();

        $fDisciplina = trim($_POST['filtro_disciplina'] ?? $_GET['filtro_disciplina'] ?? 'Todas');
        $fPais = trim($_POST['filtro_pais'] ?? $_GET['filtro_pais'] ?? 'Todos');
        $fMinCarreras = (int) ($_POST['filtro_min_carreras'] ?? $_GET['filtro_min_carreras'] ?? 0);

        $sql = "
            SELECT c.id, c.nombre_completo, c.email, c.pais, c.total_carreras, c.consentimiento_avisos,
                   COALESCE(d.nombre, 'General') AS disciplina_nombre
            FROM corredores c
            LEFT JOIN disciplinas d ON d.id = c.disciplina_preferida_id
            WHERE 1=1
        ";
        $params = [];

        if ($fDisciplina !== 'Todas' && $fDisciplina !== '') {
            $sql .= ' AND d.nombre = ?';
            $params[] = $fDisciplina;
        }
        if ($fPais !== 'Todos' && $fPais !== '') {
            $sql .= ' AND c.pais = ?';
            $params[] = $fPais;
        }
        if ($fMinCarreras > 0) {
            $sql .= ' AND c.total_carreras >= ?';
            $params[] = $fMinCarreras;
        }
        $sql .= ' ORDER BY c.consentimiento_avisos DESC, c.total_carreras DESC';

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        $segmento = $stmt->fetchAll();

        $autorizados = array_values(array_filter($segmento, fn($r) => (int) $r['consentimiento_avisos'] === 1));
        $bloqueados = array_values(array_filter($segmento, fn($r) => (int) $r['consentimiento_avisos'] === 0));

        if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'send_aviso') {
            $asunto = trim($_POST['asunto'] ?? '');
            $mensaje = trim($_POST['mensaje'] ?? '');

            if ($asunto === '' || $mensaje === '') {
                set_flash('error', 'Ingresa un asunto y mensaje para la convocatoria.');
            } elseif (count($autorizados) === 0) {
                set_flash('error', 'No hay atletas con consentimiento activo para este filtro. No se envió ningún aviso.');
            } else {
                $ins = $this->db->prepare(
                    'INSERT INTO avisos_enviados (admin_id, asunto, mensaje, filtro_disciplina, filtro_pais, filtro_min_carreras, total_destinatarios, bloqueados_sin_consentimiento)
                     VALUES (?, ?, ?, ?, ?, ?, ?, ?)'
                );
                $ins->execute([
                    $admin['id'],
                    $asunto,
                    $mensaje,
                    $fDisciplina,
                    $fPais,
                    $fMinCarreras,
                    count($autorizados),
                    count($bloqueados),
                ]);
                set_flash('success', 'Convocatoria enviada a ' . count($autorizados) . ' corredores autorizados (' . count($bloqueados) . ' bloqueados automáticamente por falta de consentimiento).');
                redirect_to('/admin/avisos');
            }
        }

        $disciplinas = $this->db->query('SELECT nombre FROM disciplinas ORDER BY id ASC')->fetchAll();
        $paises = $this->db->query('SELECT DISTINCT pais FROM corredores ORDER BY pais ASC')->fetchAll();
        $historialAvisos = $this->db->query('SELECT * FROM avisos_enviados ORDER BY enviado_en DESC LIMIT 8')->fetchAll();

        render_view('admin/avisos', [
            'title'           => 'Avisos Segmentados (Legal 2026) — conquista Gestión',
            'activeNav'       => 'admin',
            'adminTab'        => 'avisos',
            'admin'           => $admin,
            'disciplinas'     => $disciplinas,
            'paises'          => $paises,
            'fDisciplina'     => $fDisciplina,
            'fPais'           => $fPais,
            'fMinCarreras'    => $fMinCarreras,
            'autorizados'     => $autorizados,
            'bloqueados'      => $bloqueados,
            'historialAvisos' => $historialAvisos,
        ]);
    }

    public function reportes(): void
    {
        $admin = $this->requireAdmin();
        $datos = $this->reportesService->getSponsorAggregatedData();

        if (isset($_GET['export']) && $_GET['export'] === 'csv') {
            header('Content-Type: text/csv; charset=utf-8');
            header('Content-Disposition: attachment; filename="reporte_auspiciadores_conquista_' . date('Ymd') . '.csv"');
            $out = fopen('php://output', 'wb');
            fprintf($out, chr(0xEF) . chr(0xBB) . chr(0xBF));
            fputcsv($out, ['Dimension', 'Categoria', 'Total_Atletas'], ';');

            foreach (['País de Origen' => $datos['por_pais'], 'Género' => $datos['por_genero'], 'Tramo Etario' => $datos['por_edad'], 'Disciplina' => $datos['por_disciplina']] as $dim => $rows) {
                foreach ($rows as $r) {
                    fputcsv($out, [$dim, $r['etiqueta'], $r['total']], ';');
                }
            }
            fclose($out);
            exit;
        }

        render_view('admin/reportes', [
            'title'     => 'Reportes para Auspiciadores — conquista Gestión',
            'activeNav' => 'admin',
            'adminTab'  => 'reportes',
            'admin'     => $admin,
            'datos'     => $datos,
        ]);
    }
}
