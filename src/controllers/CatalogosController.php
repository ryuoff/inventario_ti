<?php
class CatalogosController {
    private PDO $db;

    // Mapa de catálogos: clave => [tabla, pk, columnas_editables]
    private array $catalogs = [
        'tipos'         => ['tabla'=>'tipos_equipo',        'pk'=>'id_tipo',       'campos'=>['nombre','descripcion']],
        'estados'       => ['tabla'=>'estados_equipo',      'pk'=>'id_estado',     'campos'=>['nombre','descripcion']],
        'areas'         => ['tabla'=>'areas',               'pk'=>'id_area',       'campos'=>['nombre']],
        'proveedores'   => ['tabla'=>'proveedores',         'pk'=>'id_proveedor',  'campos'=>['nombre','contacto','telefono','email','sitio_web']],
        'software'      => ['tabla'=>'software',            'pk'=>'id_software',   'campos'=>['nombre','descripcion']],
        'cat_consumibles'=> ['tabla'=>'categorias_consumible','pk'=>'id_categoria','campos'=>['nombre']],
        'cat_tickets'   => ['tabla'=>'categorias_ticket',   'pk'=>'id_categoria',  'campos'=>['nombre']],
    ];

    public function __construct() { $this->db = Database::connect(); }

    public function index(): void {
        Auth::requireRole([ROL_ADMIN]);
        $fetch = function($q){ try{ return $this->db->query($q)->fetchAll(); }catch(\Exception $e){ return []; } };
        $tipos          = $fetch("SELECT * FROM tipos_equipo ORDER BY nombre");
        $estados        = $fetch("SELECT * FROM estados_equipo ORDER BY nombre");
        $areas          = $fetch("SELECT * FROM areas ORDER BY nombre");
        $proveedores    = $fetch("SELECT * FROM proveedores ORDER BY nombre");
        $softwares      = $fetch("SELECT * FROM software ORDER BY nombre");
        $cat_consumibles= $fetch("SELECT * FROM categorias_consumible ORDER BY nombre");
        $cat_tickets    = $fetch("SELECT * FROM categorias_ticket ORDER BY nombre");
        require SRC_PATH.'/views/catalogos/index.php';
    }

    public function store(): void {
        Auth::requireRole([ROL_ADMIN]);
        if($_SERVER['REQUEST_METHOD']!=='POST'){ header('Location: index.php?page=catalogos'); exit; }
        $cat   = $_POST['cat'] ?? '';
        $cfg   = $this->catalogs[$cat] ?? null;
        if(!$cfg){ Auth::flash('error','Catálogo inválido.'); header('Location: index.php?page=catalogos'); exit; }

        $campos = array_intersect_key($_POST, array_flip($cfg['campos']));
        $campos = array_filter($campos, fn($v)=>trim($v)!=='');
        if(empty($campos['nombre']??null)){ Auth::flash('error','El nombre es requerido.'); header('Location: index.php?page=catalogos#'.$cat); exit; }

        try {
            $cols   = implode(',', array_keys($campos));
            $placeh = implode(',', array_fill(0, count($campos), '?'));
            $this->db->prepare("INSERT INTO {$cfg['tabla']} ($cols) VALUES ($placeh)")
                     ->execute(array_values($campos));
            Auth::flash('success', 'Registro agregado correctamente.');
        } catch(\Exception $e){
            Auth::flash('error', 'Error: '.$e->getMessage());
        }
        header('Location: index.php?page=catalogos#'.$cat); exit;
    }

    public function update(): void {
        Auth::requireRole([ROL_ADMIN]);
        if($_SERVER['REQUEST_METHOD']!=='POST'){ header('Location: index.php?page=catalogos'); exit; }
        $cat  = $_POST['cat'] ?? '';
        $id   = (int)($_POST['id'] ?? 0);
        $cfg  = $this->catalogs[$cat] ?? null;
        if(!$cfg || !$id){ Auth::flash('error','Datos inválidos.'); header('Location: index.php?page=catalogos'); exit; }

        $campos = array_intersect_key($_POST, array_flip($cfg['campos']));
        if(empty($campos['nombre']??null)){ Auth::flash('error','El nombre es requerido.'); header('Location: index.php?page=catalogos#'.$cat); exit; }

        try {
            $sets = implode(', ', array_map(fn($c)=>"$c=?", array_keys($campos)));
            $vals = array_values($campos);
            $vals[]= $id;
            $this->db->prepare("UPDATE {$cfg['tabla']} SET $sets WHERE {$cfg['pk']}=?")->execute($vals);
            Auth::flash('success', 'Registro actualizado.');
        } catch(\Exception $e){
            Auth::flash('error', 'Error: '.$e->getMessage());
        }
        header('Location: index.php?page=catalogos#'.$cat); exit;
    }

    public function delete(): void {
        Auth::requireRole([ROL_ADMIN]);
        if($_SERVER['REQUEST_METHOD']!=='POST'){ header('Location: index.php?page=catalogos'); exit; }
        $cat = $_POST['cat'] ?? '';
        $id  = (int)($_POST['id'] ?? 0);
        $cfg = $this->catalogs[$cat] ?? null;
        if(!$cfg || !$id){ Auth::flash('error','Datos inválidos.'); header('Location: index.php?page=catalogos'); exit; }

        try {
            $this->db->prepare("DELETE FROM {$cfg['tabla']} WHERE {$cfg['pk']}=?")->execute([$id]);
            Auth::flash('success', 'Registro eliminado.');
        } catch(\Exception $e){
            Auth::flash('error', 'No se puede eliminar: está en uso por otros registros.');
        }
        header('Location: index.php?page=catalogos#'.$cat); exit;
    }
}
