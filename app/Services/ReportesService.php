<?php
/**
 * Servicio de KPIs para Dashboard de Omar y Reportes Agrupados para Auspiciadores
 */

declare(strict_types=1);

class ReportesService
{
    public function __construct(private PDO $db) {}

    public function getDashboardKpis(): array
    {
        $totalCorredores = (int) $this->db->query('SELECT COUNT(*) FROM corredores')->fetchColumn();
        $recurrentes = (int) $this->db->query('SELECT COUNT(*) FROM corredores WHERE total_carreras >= 2')->fetchColumn();
        $conConsentimiento = (int) $this->db->query('SELECT COUNT(*) FROM corredores WHERE consentimiento_avisos = 1')->fetchColumn();
        $extranjeros = (int) $this->db->query("SELECT COUNT(*) FROM corredores WHERE pais <> 'Chile'")->fetchColumn();
        $pendientesDuplicados = (int) $this->db->query("SELECT COUNT(*) FROM importaciones_staging WHERE estado = 'pendiente'")->fetchColumn();

        return [
            'atletas_unicos'       => $totalCorredores,
            'tasa_recurrencia'     => $totalCorredores > 0 ? round(($recurrentes / $totalCorredores) * 100, 1) : 0,
            'pct_consentimiento'   => $totalCorredores > 0 ? round(($conConsentimiento / $totalCorredores) * 100, 1) : 0,
            'turistas_extranjeros' => $extranjeros,
            'pendientes_revision'  => $pendientesDuplicados,
        ];
    }

    public function getComparativa2025vs2026(): array
    {
        $sql = "
            SELECT
                d.nombre AS disciplina,
                SUM(CASE WHEN e.edicion_anio = 2025 THEN e.cupos_ocupados ELSE 0 END) AS inscritos_2025,
                SUM(CASE WHEN e.edicion_anio = 2026 THEN e.cupos_ocupados ELSE 0 END) AS inscritos_2026
            FROM eventos e
            INNER JOIN disciplinas d ON d.id = e.disciplina_id
            WHERE e.edicion_anio IN (2025, 2026)
            GROUP BY d.id, d.nombre
            ORDER BY d.id ASC
        ";
        return $this->db->query($sql)->fetchAll();
    }

    public function getCuadroHonor(): array
    {
        $sql = "
            SELECT c.id, c.nombre_completo, c.email, c.telefono, c.consentimiento_avisos,
                   c.ciudad, c.pais, c.total_carreras, d.nombre AS disciplina
            FROM corredores c
            LEFT JOIN disciplinas d ON d.id = c.disciplina_preferida_id
            WHERE c.cuadro_honor = 1
            ORDER BY c.total_carreras DESC, c.nombre_completo ASC
        ";
        return $this->db->query($sql)->fetchAll();
    }

    public function getCumpleanosAutorizados(): array
    {
        $mesActual = (int) date('m');
        $stmt = $this->db->prepare("
            SELECT id, nombre_completo, email, telefono, fecha_nacimiento, ciudad, pais, total_carreras
            FROM corredores
            WHERE consentimiento_avisos = 1
              AND fecha_nacimiento IS NOT NULL
              AND MONTH(fecha_nacimiento) = ?
            ORDER BY DAY(fecha_nacimiento) ASC
        ");
        $stmt->execute([$mesActual]);
        return $stmt->fetchAll();
    }

    public function getSponsorAggregatedData(): array
    {
        $porPais = $this->db->query(
            "SELECT pais AS etiqueta, COUNT(*) AS total FROM corredores GROUP BY pais ORDER BY total DESC"
        )->fetchAll();

        $porGenero = $this->db->query(
            "SELECT CASE genero WHEN 'M' THEN 'Masculino' WHEN 'F' THEN 'Femenino' ELSE 'Otro' END AS etiqueta, COUNT(*) AS total
             FROM corredores GROUP BY genero ORDER BY total DESC"
        )->fetchAll();

        $porDisciplina = $this->db->query(
            "SELECT COALESCE(d.nombre, 'Sin definir') AS etiqueta, COUNT(c.id) AS total
             FROM corredores c
             LEFT JOIN disciplinas d ON d.id = c.disciplina_preferida_id
             GROUP BY d.id, d.nombre ORDER BY total DESC"
        )->fetchAll();

        $porEdad = $this->db->query(
            "SELECT
                CASE
                    WHEN TIMESTAMPDIFF(YEAR, fecha_nacimiento, CURDATE()) < 30 THEN '18-29 años'
                    WHEN TIMESTAMPDIFF(YEAR, fecha_nacimiento, CURDATE()) BETWEEN 30 AND 39 THEN '30-39 años'
                    WHEN TIMESTAMPDIFF(YEAR, fecha_nacimiento, CURDATE()) BETWEEN 40 AND 49 THEN '40-49 años'
                    ELSE '50+ años'
                END AS etiqueta,
                COUNT(*) AS total
             FROM corredores
             WHERE fecha_nacimiento IS NOT NULL
             GROUP BY etiqueta
             ORDER BY etiqueta ASC"
        )->fetchAll();

        return [
            'por_pais'       => $porPais,
            'por_genero'     => $porGenero,
            'por_disciplina' => $porDisciplina,
            'por_edad'       => $porEdad,
        ];
    }
}
