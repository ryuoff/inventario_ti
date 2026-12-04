<?php $pageTitle='Catálogos'; $breadcrumb='Catálogos'; ob_start(); ?>

<?php $flash=Auth::getFlash(); if($flash): ?>
<div class="alert alert-<?=$flash['type']?>" style="margin-bottom:16px">
  <i class="fa-solid <?=$flash['type']==='success'?'fa-circle-check':'fa-circle-xmark'?>"></i>
  <?=htmlspecialchars($flash['message'])?>
  <button onclick="this.parentElement.remove()" class="alert-close">&times;</button>
</div>
<?php endif; ?>

<div class="page-header">
  <div><h1>Catálogos del Sistema</h1><p style="color:var(--text-dim)">Administra los valores de referencia</p></div>
</div>

<?php
// Modal edición inline via JS
// Definición de catálogos con sus columnas y PK
$cats = [
  'tipos'          => ['titulo'=>'Tipos de Equipo',        'icon'=>'fa-computer',       'pk'=>'id_tipo',       'items'=>$tipos,           'campos'=>[['nombre','Nombre','text',true],['descripcion','Descripción','text',false]]],
  'estados'        => ['titulo'=>'Estados de Equipo',      'icon'=>'fa-toggle-on',      'pk'=>'id_estado',     'items'=>$estados,         'campos'=>[['nombre','Nombre','text',true],['descripcion','Descripción','text',false]]],
  'areas'          => ['titulo'=>'Áreas / Deptos.',        'icon'=>'fa-building',       'pk'=>'id_area',       'items'=>$areas,           'campos'=>[['nombre','Nombre','text',true]]],
  'proveedores'    => ['titulo'=>'Proveedores',            'icon'=>'fa-truck',          'pk'=>'id_proveedor',  'items'=>$proveedores,     'campos'=>[['nombre','Nombre','text',true],['contacto','Contacto','text',false],['telefono','Teléfono','text',false],['email','Email','email',false]]],
  'software'       => ['titulo'=>'Software',               'icon'=>'fa-compact-disc',   'pk'=>'id_software',   'items'=>$softwares,       'campos'=>[['nombre','Nombre','text',true],['descripcion','Descripción','text',false]]],
  'cat_consumibles'=> ['titulo'=>'Categorías Consumibles', 'icon'=>'fa-boxes-stacked',  'pk'=>'id_categoria',  'items'=>$cat_consumibles, 'campos'=>[['nombre','Nombre','text',true]]],
  'cat_tickets'    => ['titulo'=>'Categorías Tickets',     'icon'=>'fa-ticket',         'pk'=>'id_categoria',  'items'=>$cat_tickets,     'campos'=>[['nombre','Nombre','text',true]]],
];
?>

<div class="dash-grid">
<?php foreach($cats as $catKey => $cat): ?>
<div class="card" id="<?=$catKey?>">
  <div class="card-header">
    <span class="card-title"><i class="fa-solid <?=$cat['icon']?>"></i> <?=$cat['titulo']?></span>
    <span class="badge badge-blue"><?=count($cat['items']??[])?></span>
  </div>
  <div class="card-body" style="padding:0">

    <!-- Lista de items -->
    <div style="max-height:260px;overflow-y:auto">
    <?php if(empty($cat['items'])): ?>
      <div style="padding:20px;color:var(--text-dim);font-size:13px;text-align:center">Sin registros</div>
    <?php else: foreach($cat['items'] as $item):
        $id = $item[$cat['pk']]; ?>
      <div style="display:flex;align-items:center;justify-content:space-between;padding:9px 16px;border-bottom:1px solid var(--border);font-size:13px"
           id="row-<?=$catKey?>-<?=$id?>">
        <div>
          <span><?=htmlspecialchars($item['nombre'])?></span>
          <?php if(!empty($item['descripcion'])): ?><span class="text-muted" style="font-size:11px;margin-left:8px"><?=htmlspecialchars(mb_substr($item['descripcion'],0,50))?></span><?php endif; ?>
          <?php if(!empty($item['contacto'])): ?><span class="text-muted" style="font-size:11px;margin-left:8px"><?=htmlspecialchars($item['contacto'])?></span><?php endif; ?>
        </div>
        <div style="display:flex;gap:6px;flex-shrink:0">
          <!-- Btn Editar -->
          <button onclick="openEdit('<?=$catKey?>',<?=$id?>,<?=htmlspecialchars(json_encode($item),ENT_QUOTES)?>)"
                  class="btn btn-sm btn-secondary" title="Editar" style="padding:4px 8px">
            <i class="fa-solid fa-pen" style="font-size:11px"></i>
          </button>
          <!-- Btn Eliminar -->
          <form method="POST" action="index.php?page=catalogos&action=delete"
                onsubmit="return confirm('¿Eliminar «<?=htmlspecialchars(addslashes($item['nombre']))?>»?')">
            <input type="hidden" name="cat" value="<?=$catKey?>">
            <input type="hidden" name="id"  value="<?=$id?>">
            <button type="submit" class="btn btn-sm btn-danger" title="Eliminar" style="padding:4px 8px">
              <i class="fa-solid fa-trash" style="font-size:11px"></i>
            </button>
          </form>
        </div>
      </div>
    <?php endforeach; endif; ?>
    </div>

    <!-- Formulario agregar nuevo -->
    <div style="padding:12px 16px;background:var(--bg-3);border-top:1px solid var(--border)">
      <form method="POST" action="index.php?page=catalogos&action=store" style="display:flex;gap:8px;flex-wrap:wrap;align-items:flex-end">
        <input type="hidden" name="cat" value="<?=$catKey?>">
        <?php foreach($cat['campos'] as [$campo,$label,$tipo,$req]): ?>
        <div style="flex:<?=$req?'1 1 140px':'1 1 120px'?>;min-width:100px">
          <label style="font-size:10px;color:var(--text-dim);display:block;margin-bottom:3px;text-transform:uppercase"><?=$label?><?=$req?' *':''?></label>
          <input type="<?=$tipo?>" name="<?=$campo?>" placeholder="<?=$label?>"
                 <?=$req?'required':''?>
                 style="padding:7px 10px;font-size:12px;width:100%;background:var(--bg-2);border:1px solid var(--border);border-radius:6px;color:var(--text)">
        </div>
        <?php endforeach; ?>
        <button type="submit" class="btn btn-primary" style="padding:7px 14px;font-size:12px;flex-shrink:0">
          <i class="fa-solid fa-plus"></i> Agregar
        </button>
      </form>
    </div>

  </div>
</div>
<?php endforeach; ?>
</div>

<!-- Modal de edición -->
<div id="editModal" style="display:none;position:fixed;inset:0;background:rgba(0,0,0,.6);z-index:9999;align-items:center;justify-content:center">
  <div style="background:var(--bg-2);border:1px solid var(--border);border-radius:12px;padding:24px;width:420px;max-width:95vw">
    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:20px">
      <h3 style="font-size:15px;margin:0">Editar registro</h3>
      <button onclick="closeEdit()" style="background:none;border:none;color:var(--text-dim);font-size:20px;cursor:pointer">&times;</button>
    </div>
    <form method="POST" action="index.php?page=catalogos&action=update" id="editForm">
      <input type="hidden" name="cat" id="editCat">
      <input type="hidden" name="id"  id="editId">
      <div id="editFields" style="display:flex;flex-direction:column;gap:12px;margin-bottom:20px"></div>
      <div style="display:flex;gap:8px;justify-content:flex-end">
        <button type="button" onclick="closeEdit()" class="btn btn-secondary">Cancelar</button>
        <button type="submit" class="btn btn-primary"><i class="fa-solid fa-check"></i> Guardar</button>
      </div>
    </form>
  </div>
</div>

<script>
const catFields = <?= json_encode(array_map(fn($c)=>array_map(fn($f)=>['campo'=>$f[0],'label'=>$f[1],'tipo'=>$f[2],'req'=>$f[3]], $c['campos']), $cats)) ?>;

function openEdit(catKey, id, item) {
  document.getElementById('editCat').value = catKey;
  document.getElementById('editId').value  = id;
  const fields = catFields[catKey] || [];
  const container = document.getElementById('editFields');
  container.innerHTML = '';
  fields.forEach(f => {
    const val = item[f.campo] || '';
    container.innerHTML += `
      <div>
        <label style="font-size:12px;color:var(--text-dim);display:block;margin-bottom:4px">${f.label}${f.req?' *':''}</label>
        <input type="${f.tipo}" name="${f.campo}" value="${String(val).replace(/"/g,'&quot;')}"
               ${f.req?'required':''}
               style="width:100%;padding:9px 12px;background:var(--bg-3);border:1px solid var(--border);border-radius:6px;color:var(--text);font-size:13px">
      </div>`;
  });
  const modal = document.getElementById('editModal');
  modal.style.display = 'flex';
}
function closeEdit() {
  document.getElementById('editModal').style.display = 'none';
}
document.getElementById('editModal').addEventListener('click', function(e){
  if(e.target===this) closeEdit();
});
</script>

<?php $content=ob_get_clean(); require SRC_PATH.'/views/layouts/main.php';
