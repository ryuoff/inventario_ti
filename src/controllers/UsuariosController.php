<?php
class UsuariosController {
    private PDO $db;
    public function __construct() { $this->db = Database::connect(); }

    public function index(): void {
        Auth::requireRole([ROL_ADMIN]);
        try {
            $usuarios = $this->db->query(
                "SELECT id, nombre, username, email, rol, activo, ultimo_acceso, creado_en FROM usuarios ORDER BY rol, nombre"
            )->fetchAll();
        } catch(Exception $e){ $usuarios=[]; $error_db=$e->getMessage(); }
        require SRC_PATH.'/views/usuarios/index.php';
    }

    public function create(): void {
        Auth::requireRole([ROL_ADMIN]);
        $usuario = [];
        require SRC_PATH.'/views/usuarios/form.php';
    }

    public function store(): void {
        Auth::requireRole([ROL_ADMIN]);
        if($_SERVER['REQUEST_METHOD']!=='POST'){header('Location: index.php?page=usuarios');exit;}

        $nombre   = trim($_POST['nombre']??'');
        $username = trim($_POST['username']??'');
        $email    = trim($_POST['email']??'');
        $rol      = $_POST['rol']??'consulta';
        $password = $_POST['password']??'';
        $confirmar= $_POST['password_confirm']??'';

        if(!$nombre||!$username||!$email||!$password){
            Auth::flash('error','Todos los campos son obligatorios.');
            header('Location: index.php?page=usuarios&action=create');exit;
        }
        if($password !== $confirmar){
            Auth::flash('error','Las contraseñas no coinciden.');
            header('Location: index.php?page=usuarios&action=create');exit;
        }
        if(strlen($password) < 4){
            Auth::flash('error','La contraseña debe tener al menos 4 caracteres.');
            header('Location: index.php?page=usuarios&action=create');exit;
        }

        try {
            $this->db->prepare(
                "INSERT INTO usuarios (nombre, username, email, password_hash, rol, activo) VALUES (?,?,?,MD5(?),?,1)"
            )->execute([$nombre, $username, $email, $password, $rol]);
            Audit::log('usuarios','INSERT',$username,'rol','',$rol);
            Auth::flash('success', "Usuario '$username' creado correctamente. Puede iniciar sesión con rol: $rol.");
        } catch(Exception $e){
            if(str_contains($e->getMessage(),'Duplicate')){
                Auth::flash('error','El username o email ya existe.');
            } else {
                Auth::flash('error','Error: '.$e->getMessage());
            }
        }
        header('Location: index.php?page=usuarios');exit;
    }

    public function edit(): void {
        Auth::requireRole([ROL_ADMIN]);
        $stmt = $this->db->prepare("SELECT * FROM usuarios WHERE id=?");
        $stmt->execute([$_GET['id']??0]);
        $usuario = $stmt->fetch();
        if(!$usuario){Auth::flash('error','Usuario no encontrado.');header('Location: index.php?page=usuarios');exit;}
        // No permitir editar el propio admin logueado si es el único admin
        require SRC_PATH.'/views/usuarios/form.php';
    }

    public function update(): void {
        Auth::requireRole([ROL_ADMIN]);
        if($_SERVER['REQUEST_METHOD']!=='POST'){header('Location: index.php?page=usuarios');exit;}

        $id       = (int)($_GET['id']??0);
        $nombre   = trim($_POST['nombre']??'');
        $username = trim($_POST['username']??'');
        $email    = trim($_POST['email']??'');
        $rol      = $_POST['rol']??'consulta';
        $password = $_POST['password']??'';
        $confirmar= $_POST['password_confirm']??'';

        // Evitar que el admin se baje el rol a sí mismo
        if($id === Auth::id() && $rol !== ROL_ADMIN){
            Auth::flash('error','No puedes cambiar tu propio rol de administrador.');
            header('Location: index.php?page=usuarios&action=edit&id='.$id);exit;
        }

        try {
            if($password){
                if($password !== $confirmar){
                    Auth::flash('error','Las contraseñas no coinciden.');
                    header('Location: index.php?page=usuarios&action=edit&id='.$id);exit;
                }
                $this->db->prepare("UPDATE usuarios SET nombre=?,username=?,email=?,rol=?,password_hash=MD5(?) WHERE id=?")
                    ->execute([$nombre,$username,$email,$rol,$password,$id]);
            } else {
                $this->db->prepare("UPDATE usuarios SET nombre=?,username=?,email=?,rol=? WHERE id=?")
                    ->execute([$nombre,$username,$email,$rol,$id]);
            }
            Audit::log('usuarios','UPDATE',(string)$id,'','','Datos actualizados');
            Auth::flash('success','Usuario actualizado correctamente.');
        } catch(Exception $e){
            Auth::flash('error', str_contains($e->getMessage(),'Duplicate')?'El username o email ya existe.':'Error: '.$e->getMessage());
        }
        header('Location: index.php?page=usuarios');exit;
    }

    public function toggleActivo(): void {
        Auth::requireRole([ROL_ADMIN]);
        $id = (int)($_GET['id']??0);
        if($id === Auth::id()){
            Auth::flash('error','No puedes desactivarte a ti mismo.');
            header('Location: index.php?page=usuarios');exit;
        }
        try {
            $this->db->prepare("UPDATE usuarios SET activo = NOT activo WHERE id=?")->execute([$id]);
            Auth::flash('success','Estado del usuario actualizado.');
        } catch(Exception $e){ Auth::flash('error','Error: '.$e->getMessage()); }
        header('Location: index.php?page=usuarios');exit;
    }

    public function delete(): void {
        Auth::requireRole([ROL_ADMIN]);
        $id = (int)($_GET['id']??0);
        if($id === Auth::id()){
            Auth::flash('error','No puedes eliminar tu propia cuenta.');
            header('Location: index.php?page=usuarios');exit;
        }
        try {
            $this->db->prepare("DELETE FROM usuarios WHERE id=?")->execute([$id]);
            Audit::log('usuarios','DELETE',(string)$id,'','','Usuario eliminado');
            Auth::flash('success','Usuario eliminado.');
        } catch(Exception $e){ Auth::flash('error','No se puede eliminar.'); }
        header('Location: index.php?page=usuarios');exit;
    }
}
