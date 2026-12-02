<?php
/**
 * Servicio de importación CSV (Welcu / Cronometraje) y detección de duplicados
 */

declare(strict_types=1);

class CsvImportService
{
    public function __construct(private PDO $db) {}

    public function processUpload(string $tmpPath, string $originalName, string $fuente): array
    {
        $handle = fopen($tmpPath, 'rb');
        if (!$handle) {
            return ['ok' => false, 'error' => 'No se pudo leer el archivo CSV subido.'];
        }

        $firstLine = fgets($handle);
        if ($firstLine === false) {
            fclose($handle);
            return ['ok' => false, 'error' => 'El archivo CSV está vacío.'];
        }

        // Detectar separador (punto y coma típico de Excel ES o coma estándar)
        $delimiter = (substr_count($firstLine, ';') > substr_count($firstLine, ',')) ? ';' : ',';
        rewind($handle);

        $headers = fgetcsv($handle, 0, $delimiter);
        if (!$headers) {
            fclose($handle);
            return ['ok' => false, 'error' => 'Cabeceras CSV inválidas.'];
        }

        // Limpiar BOM UTF-8 y normalizar cabeceras
        $headers[0] = preg_replace('/^\xEF\xBB\xBF/', '', (string) $headers[0]);
        $normalizedHeaders = array_map(function ($h) {
            $h = strtolower(trim((string) $h));
            return str_replace([' ', '-', '/'], '_', $h);
        }, $headers);

        $inserted = 0;
        $duplicates = 0;

        $insStmt = $this->db->prepare(
            'INSERT INTO importaciones_staging
             (archivo_origen, fuente, nombre_completo, rut_pasaporte, email, telefono, pais, genero, fecha_nacimiento,
              evento_nombre, dorsal, categoria, tiempo_oficial, corredor_sugerido_id, motivo_coincidencia, estado)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, "pendiente")'
        );

        while (($row = fgetcsv($handle, 0, $delimiter)) !== false) {
            if (count($row) === 1 && trim((string) $row[0]) === '') {
                continue;
            }

            $data = [];
            foreach ($normalizedHeaders as $idx => $key) {
                $data[$key] = trim((string) ($row[$idx] ?? ''));
            }

            $nombre = $data['nombre_completo'] ?? $data['nombre'] ?? $data['atleta'] ?? '';
            $email  = strtolower($data['email'] ?? $data['correo'] ?? '');
            $rut    = $data['rut_pasaporte'] ?? $data['rut'] ?? $data['pasaporte'] ?? '';

            if ($nombre === '' || $email === '') {
                continue;
            }

            $pais     = $data['pais'] ?? 'Chile';
            $telefono = $data['telefono'] ?? null;
            $genero   = in_array(strtoupper($data['genero'] ?? 'M'), ['M', 'F', 'OTRO'], true)
                ? ucfirst(strtolower($data['genero'] ?? 'M'))
                : 'M';
            if ($genero === 'M' || $genero === 'F') {
                // ok
            } else {
                $genero = 'Otro';
            }
            $fnac     = $this->normalizeDate($data['fecha_nacimiento'] ?? '');
            $evento   = $data['evento'] ?? $data['evento_nombre'] ?? 'Conquista Volcán Osorno (CVO) 2027';
            $dorsal   = $data['dorsal'] ?? null;
            $cat      = $data['categoria'] ?? 'General';
            $tiempo   = !empty($data['tiempo_oficial'] ?? $data['tiempo'] ?? '') ? ($data['tiempo_oficial'] ?? $data['tiempo']) : null;

            [$sugId, $motivo] = $this->detectDuplicate($rut, $email);
            if ($sugId !== null) {
                $duplicates++;
            }

            $insStmt->execute([
                $originalName,
                $fuente,
                $nombre,
                $rut !== '' ? $rut : null,
                $email,
                $telefono,
                $pais !== '' ? $pais : 'Chile',
                $genero,
                $fnac,
                $evento,
                $dorsal,
                $cat,
                $tiempo,
                $sugId,
                $motivo,
            ]);
            $inserted++;
        }

        fclose($handle);
        return ['ok' => true, 'inserted' => $inserted, 'duplicates' => $duplicates];
    }

    private function detectDuplicate(string $rut, string $email): array
    {
        if ($rut !== '') {
            $stmt = $this->db->prepare('SELECT id FROM corredores WHERE rut_pasaporte = ? LIMIT 1');
            $stmt->execute([$rut]);
            $match = $stmt->fetch();
            if ($match) {
                return [(int) $match['id'], 'Coincidencia exacta de RUT/Pasaporte'];
            }
        }

        $stmt = $this->db->prepare('SELECT id FROM corredores WHERE LOWER(email) = ? LIMIT 1');
        $stmt->execute([strtolower($email)]);
        $match = $stmt->fetch();
        if ($match) {
            return [(int) $match['id'], 'Coincidencia exacta de Email'];
        }

        return [null, 'Atleta nuevo sin coincidencias previas'];
    }

    private function normalizeDate(string $raw): ?string
    {
        $raw = trim($raw);
        if ($raw === '') {
            return null;
        }
        if (preg_match('/^(\d{4})-(\d{2})-(\d{2})$/', $raw)) {
            return $raw;
        }
        if (preg_match('/^(\d{2})[\/\-](\d{2})[\/\-](\d{4})$/', $raw, $m)) {
            return "{$m[3]}-{$m[2]}-{$m[1]}";
        }
        return null;
    }

    public function loadDemoBatch(): array
    {
        $demoRows = [
            ['Carlos Munoz', '16.482.910-3', 'carlos.munoz@osorno.cl', '+56 9 8412 3301', 'Chile', 'M', '1988-12-02', 'Conquista Volcán Osorno (CVO) 2027', 'CVO-109', 'Máster A Varones', null],
            ['Elena Meier', 'CH-88412033', 'elena.meier@zurich-swim.ch', '+41 79 331 8840', 'Suiza', 'F', '1994-12-04', 'Antillanca Trail Run 2026', 'ANT-312', 'Trail 32K Damas', null],
            ['Fernanda Lagos', '19.882.104-2', 'fernanda.lagos@puertomontt.cl', '+56 9 9123 4455', 'Chile', 'F', '1995-08-22', 'Conquista Volcán Osorno (CVO) 2027', 'CVO-512', 'Damas General', null],
        ];

        $ins = $this->db->prepare(
            'INSERT INTO importaciones_staging
             (archivo_origen, fuente, nombre_completo, rut_pasaporte, email, telefono, pais, genero, fecha_nacimiento,
              evento_nombre, dorsal, categoria, tiempo_oficial, corredor_sugerido_id, motivo_coincidencia, estado)
             VALUES ("lote_demo_welcu.csv", "Welcu", ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, "pendiente")'
        );

        $duplicates = 0;
        foreach ($demoRows as $r) {
            [$sugId, $motivo] = $this->detectDuplicate($r[1], $r[2]);
            if ($sugId !== null) {
                $duplicates++;
            }
            $ins->execute([$r[0], $r[1], $r[2], $r[3], $r[4], $r[5], $r[6], $r[7], $r[8], $r[9], $r[10], $sugId, $motivo]);
        }

        return ['ok' => true, 'inserted' => count($demoRows), 'duplicates' => $duplicates];
    }

    public function mergeWithExisting(int $stagingId): bool
    {
        $row = $this->getStagingRow($stagingId);
        if (!$row || $row['estado'] !== 'pendiente' || empty($row['corredor_sugerido_id'])) {
            return false;
        }

        try {
            $corredorId = (int) $row['corredor_sugerido_id'];
            $this->attachParticipationIfEventExists($corredorId, $row);
            $this->recalculateRunnerStats($corredorId);
            $this->db->prepare('UPDATE importaciones_staging SET estado = "fusionado" WHERE id = ?')->execute([$stagingId]);
            return true;
        } catch (Throwable $e) {
            return false;
        }
    }

    public function createNewRunner(int $stagingId): bool
    {
        $row = $this->getStagingRow($stagingId);
        if (!$row || $row['estado'] !== 'pendiente') {
            return false;
        }

        try {
            $check = $this->db->prepare('SELECT id FROM corredores WHERE LOWER(email) = ? LIMIT 1');
            $check->execute([strtolower($row['email'])]);
            $existing = $check->fetch();

            if ($existing) {
                $corredorId = (int) $existing['id'];
            } else {
                $ins = $this->db->prepare(
                    'INSERT INTO corredores (nombre_completo, rut_pasaporte, email, telefono, fecha_nacimiento, genero, pais, consentimiento_avisos, total_carreras, cuadro_honor)
                     VALUES (?, ?, ?, ?, ?, ?, ?, 1, 0, 0)'
                );
                $ins->execute([
                    $row['nombre_completo'],
                    $row['rut_pasaporte'],
                    strtolower($row['email']),
                    $row['telefono'],
                    $this->normalizeDate((string) $row['fecha_nacimiento']),
                    $row['genero'],
                    $row['pais'],
                ]);
                $corredorId = (int) $this->db->lastInsertId();
            }

            $this->attachParticipationIfEventExists($corredorId, $row);
            $this->recalculateRunnerStats($corredorId);

            $this->db->prepare('UPDATE importaciones_staging SET estado = "creado" WHERE id = ?')->execute([$stagingId]);
            return true;
        } catch (Throwable $e) {
            return false;
        }
    }

    public function discard(int $stagingId): bool
    {
        $stmt = $this->db->prepare('UPDATE importaciones_staging SET estado = "descartado" WHERE id = ? AND estado = "pendiente"');
        return $stmt->execute([$stagingId]);
    }

    public function recalculateRunnerStats(int $corredorId): void
    {
        $cnt = $this->db->prepare('SELECT COUNT(*) FROM participaciones_resultados WHERE corredor_id = ?');
        $cnt->execute([$corredorId]);
        $total = (int) $cnt->fetchColumn();
        $honor = $total >= 5 ? 1 : 0;

        $this->db->prepare('UPDATE corredores SET total_carreras = ?, cuadro_honor = ? WHERE id = ?')
            ->execute([$total, $honor, $corredorId]);
    }

    private function getStagingRow(int $id): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM importaciones_staging WHERE id = ? LIMIT 1');
        $stmt->execute([$id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    private function attachParticipationIfEventExists(int $corredorId, array $row): void
    {
        $evStmt = $this->db->prepare('SELECT id FROM eventos WHERE nombre LIKE ? ORDER BY id DESC LIMIT 1');
        $evStmt->execute(['%' . $row['evento_nombre'] . '%']);
        $ev = $evStmt->fetch();

        if (!$ev) {
            return;
        }

        $estado = !empty($row['tiempo_oficial']) ? 'finalizado' : 'inscrito';
        $dorsal = $row['dorsal'] ?: ('IMP-' . random_int(100, 999));

        $ins = $this->db->prepare(
            'INSERT IGNORE INTO participaciones_resultados (corredor_id, evento_id, dorsal, categoria, tiempo_oficial, estado)
             VALUES (?, ?, ?, ?, ?, ?)'
        );
        $ins->execute([
            $corredorId,
            (int) $ev['id'],
            $dorsal,
            $row['categoria'] ?: 'General',
            $row['tiempo_oficial'],
            $estado,
        ]);
    }
}
