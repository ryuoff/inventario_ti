<?php
class ConsumiblesController {
    private PDO $db;
    public function __construct() { $this->db = Database::connect(); }

    public function index(): void {
        $buscar=$_GET['buscar']??'';$page=max(1,(int)($_GET['p']??1));$perPage=20;
        try {
            $where=['1=1'];$params=[];
            if($buscar){$where[]="(c.nombre LIKE ? OR c.numero_parte LIKE ? OR c.marca LIKE ?)";$b="%$buscar%";$params[]=$b;$params[]=$b;$params[]=$b;}
            $w=implode(' AND ',$where);
            $stmtC=$this->db->prepare("SELECT COUNT(*) FROM consumibles c WHERE $w");$stmtC->execute($params);$total=(int)$stmtC->fetchColumn();
            $offset=($page-1)*$perPage;
            $stmt=$this->db->prepare("SELECT c.*,cat.nombre AS categoria FROM consumibles c JOIN categorias_consumible cat ON c.id_categoria=cat.id_categoria WHERE $w ORDER BY c.nombre LIMIT $perPage OFFSET $offset");
            $stmt->execute($params);$consumibles=$stmt->fetchAll();
        } catch(Exception $e){ $consumibles=[];$total=0;$error_db=$e->getMessage(); }
        $last_page=max(1,(int)ceil(($total??0)/$perPage));
        require SRC_PATH.'/views/consumibles/index.php';
    }

    public function movimiento(): void {
        Auth::requireRole([ROL_ADMIN,ROL_TECNICO]);
        if($_SERVER['REQUEST_METHOD']!=='POST'){header('Location: index.php?page=consumibles');exit;}
        try {
            $id=(int)$_POST['id_consumible'];$tipo=$_POST['tipo'];$cantidad=(int)$_POST['cantidad'];
            $op=$tipo==='Entrada'?'+':'-';
            // Stock anterior para historial
            $stAnt = $this->db->prepare("SELECT stock_actual,nombre FROM consumibles WHERE id_consumible=?"); $stAnt->execute([$id]); $con=$stAnt->fetch();
            $this->db->prepare("UPDATE consumibles SET stock_actual=stock_actual{$op}? WHERE id_consumible=?")->execute([$cantidad,$id]);
            $stNuevo = $this->db->prepare("SELECT stock_actual FROM consumibles WHERE id_consumible=?"); $stNuevo->execute([$id]); $stockNuevo=(int)$stNuevo->fetchColumn();
            try { $this->db->prepare("INSERT INTO hist_consumibles (id_consumible,nombre_consumible,accion,campo,valor_anterior,valor_nuevo,modificado_por) VALUES (?,?,?,?,?,?,?)")->execute([$id,$con['nombre']??'',$tipo,'stock_actual',(string)($con['stock_actual']??''),(string)$stockNuevo,Auth::user()['nombre']??'Sistema']); } catch(\Exception $e){}
            Audit::log('consumibles','UPDATE',(string)$id,'stock_actual',(string)($con['stock_actual']??''),(string)$stockNuevo);
            Auth::flash('success','Movimiento registrado.');
        } catch(Exception $e){ Auth::flash('error','Error: '.$e->getMessage()); }
        header('Location: index.php?page=consumibles');exit;
    }

    public function create(): void {
        Auth::requireRole([ROL_ADMIN,ROL_TECNICO]);
        try { $categorias=$this->db->query("SELECT * FROM categorias_consumible ORDER BY nombre")->fetchAll(); }
        catch(Exception $e){ $categorias=[]; }
        $consumible=[];
        require SRC_PATH.'/views/consumibles/form.php';
    }

    public function store(): void {
        Auth::requireRole([ROL_ADMIN,ROL_TECNICO]);
        if($_SERVER['REQUEST_METHOD']!=='POST'){header('Location: index.php?page=consumibles');exit;}
        try {
            $this->db->prepare("INSERT INTO consumibles (id_categoria,nombre,descripcion,marca,numero_parte,unidad,stock_actual,stock_minimo,ubicacion_almacen) VALUES (?,?,?,?,?,?,?,?,?)")
                ->execute([(int)$_POST['id_categoria'],trim($_POST['nombre']),trim($_POST['descripcion']??''),trim($_POST['marca']??''),trim($_POST['numero_parte']??''),trim($_POST['unidad']??'pieza'),(int)($_POST['stock_actual']??0),(int)($_POST['stock_minimo']??2),trim($_POST['ubicacion_almacen']??'')]);
            $newId=(int)$this->db->lastInsertId();
            try { $this->db->prepare("INSERT INTO hist_consumibles (id_consumible,nombre_consumible,accion,campo,valor_nuevo,modificado_por) VALUES (?,?,?,?,?,?)")->execute([$newId,trim($_POST['nombre']??''),'Alta','registro','Consumible registrado',Auth::user()['nombre']??'Sistema']); } catch(\Exception $e){}
            Audit::log('consumibles','INSERT',(string)$newId,'','',trim($_POST['nombre']??'').' registrado');
            Auth::flash('success','Consumible registrado.');
        } catch(Exception $e){ Auth::flash('error','Error: '.$e->getMessage()); }
        header('Location: index.php?page=consumibles');exit;
    }

    public function edit(): void {
        Auth::requireRole([ROL_ADMIN,ROL_TECNICO]);
        try {
            $stmt=$this->db->prepare("SELECT * FROM consumibles WHERE id_consumible=?");$stmt->execute([$_GET['id']??0]);$consumible=$stmt->fetch();
            $categorias=$this->db->query("SELECT * FROM categorias_consumible ORDER BY nombre")->fetchAll();
        } catch(Exception $e){ Auth::flash('error',$e->getMessage());header('Location: index.php?page=consumibles');exit; }
        if(!$consumible){Auth::flash('error','No encontrado.');header('Location: index.php?page=consumibles');exit;}
        require SRC_PATH.'/views/consumibles/form.php';
    }

    public function update(): void {
        Auth::requireRole([ROL_ADMIN,ROL_TECNICO]);
        try {
            $this->db->prepare("UPDATE consumibles SET id_categoria=?,nombre=?,descripcion=?,marca=?,numero_parte=?,unidad=?,stock_minimo=?,ubicacion_almacen=? WHERE id_consumible=?")
                ->execute([(int)$_POST['id_categoria'],trim($_POST['nombre']),trim($_POST['descripcion']??''),trim($_POST['marca']??''),trim($_POST['numero_parte']??''),trim($_POST['unidad']??'pieza'),(int)$_POST['stock_minimo'],trim($_POST['ubicacion_almacen']??''),(int)($_GET['id']??0)]);
            Audit::log('consumibles','UPDATE',(string)(int)($_GET['id']??0),'','','Consumible actualizado');
            Auth::flash('success','Consumible actualizado.');
        } catch(Exception $e){ Auth::flash('error','Error: '.$e->getMessage()); }
        header('Location: index.php?page=consumibles');exit;
    }
}
