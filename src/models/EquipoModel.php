<?php
class EquipoModel extends BaseModel {
    protected string $table      = 'equipos';
    protected string $primaryKey = 'id_activo';

    public function getAllCompleto(array $filters = [], int $page = 1, int $perPage = 20): array {
        $where  = ['1=1'];
        $params = [];

        if (!empty($filters['estado']))   { $where[] = 's.nombre = ?';      $params[] = $filters['estado']; }
        if (!empty($filters['tipo']))     { $where[] = 't.nombre = ?';       $params[] = $filters['tipo']; }
        if (!empty($filters['area']))     { $where[] = 'a.nombre LIKE ?';    $params[] = "%{$filters['area']}%"; }
        if (!empty($filters['buscar']))   { $where[] = '(e.id_activo LIKE ? OR e.marca LIKE ? OR e.modelo LIKE ? OR e.numero_serie LIKE ? OR e.usuario_asignado LIKE ?)';
            $b = "%{$filters['buscar']}%";
            array_push($params, $b, $b, $b, $b, $b);
        }

        $whereStr = implode(' AND ', $where);
        $offset   = ($page - 1) * $perPage;

        $sql = "SELECT e.*, t.nombre AS tipo_equipo, s.nombre AS estado,
                       a.nombre AS area, p.nombre AS proveedor,
                       DATEDIFF(e.garantia_hasta, CURDATE()) AS dias_garantia
                FROM equipos e
                JOIN tipos_equipo   t ON e.id_tipo       = t.id_tipo
                JOIN estados_equipo s ON e.id_estado     = s.id_estado
                LEFT JOIN areas       a ON e.id_area     = a.id_area
                LEFT JOIN proveedores p ON e.id_proveedor = p.id_proveedor
                WHERE {$whereStr}
                ORDER BY e.id_activo
                LIMIT {$perPage} OFFSET {$offset}";

        $countSql = "SELECT COUNT(*) FROM equipos e
                     JOIN tipos_equipo   t ON e.id_tipo   = t.id_tipo
                     JOIN estados_equipo s ON e.id_estado = s.id_estado
                     LEFT JOIN areas     a ON e.id_area   = a.id_area
                     WHERE {$whereStr}";

        $stmtCount = $this->db->prepare($countSql);
        $stmtCount->execute($params);
        $total = (int) $stmtCount->fetchColumn();

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);

        return [
            'data'      => $stmt->fetchAll(),
            'total'     => $total,
            'page'      => $page,
            'per_page'  => $perPage,
            'last_page' => (int) ceil($total / $perPage),
        ];
    }

    public function getResumenEstados(): array {
        return $this->query(
            "SELECT s.nombre AS estado, COUNT(*) AS total
             FROM equipos e JOIN estados_equipo s ON e.id_estado = s.id_estado
             GROUP BY s.nombre ORDER BY total DESC"
        );
    }

    public function getGarantiasPorVencer(int $dias = 90): array {
        return $this->query(
            "SELECT * FROM v_garantias_por_vencer WHERE dias_restantes <= ?",
            [$dias]
        );
    }

    public function getTimeline(string $idActivo): array {
        return $this->query(
            "SELECT * FROM v_timeline_equipo WHERE id_activo = ? ORDER BY fecha_cambio DESC",
            [$idActivo]
        );
    }

    public function getInversionTotal(): float {
        return (float) $this->db->query("SELECT SUM(costo) FROM equipos")->fetchColumn();
    }
}
