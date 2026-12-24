<?php
namespace App\Controllers;

use App\Models\uebModel;
use App\Models\tarjetaModel;
use App\Models\viajeModel;
use App\Models\movimientoCombustibleModel;
use App\Models\precioCombustibleModel;
use App\Models\usuarioModel;
use App\Models\cierreMensualModel;
use App\Models\auditoriaModel;

abstract class ModuloBaseController extends BaseController
{
    private array $cfg = [
        'ueb' => ['table'=>'ueb','pk'=>'id_ueb','title'=>'Unidades Empresariales de Base','fields'=>[
            'nombre_ueb'=>['Nombre de la UEB','text',true,100],
            'codigo_reeup'=>['Código REEUP','text',false,30],
        ]],
        'tarjeta' => ['table'=>'tarjeta','pk'=>'id_tarjeta','title'=>'Tarjetas magnéticas','fields'=>[
            'numero_tarjeta'=>['Número de tarjeta','text',true,30],
            'id_vehiculo'=>['Vehículo','select',true,11,'vehiculos'],
            'id_ueb'=>['UEB','select',true,11,'uebs'],
            'estado'=>['Estado','select',true,20,['ACTIVA'=>'Activa','INACTIVA'=>'Inactiva','EXTRAVIADA'=>'Extraviada']],
        ]],
        'movimiento' => ['table'=>'movimiento_combustible','pk'=>'id_movimiento','title'=>'Movimientos de combustible','fields'=>[
            'fecha_hora'=>['Fecha y hora','datetime-local',true,30],
            'id_tarjeta'=>['Tarjeta origen','select',true,11,'tarjetas'],
            'tipo_combustible'=>['Tipo de combustible','select',true,20,['Diesel'=>'Diésel','Gasolina'=>'Gasolina']],
            'id_tipo_movimiento'=>['Tipo de movimiento','select',true,11,'tipos'],
            'id_chofer'=>['Chofer','select',false,11,'choferes'],
            'id_tarjeta_destino'=>['Tarjeta destino (solo transferencias)','select',false,11,'tarjetas'],
            'litros'=>['Litros','number',true,20],
            'kilometros_recorridos'=>['Kilómetros recorridos','number',false,20],
            'numero_viajes'=>['Número de viajes','number',false,10],
            'carga_transportada_t'=>['Carga transportada (t)','number',false,20],
            'observaciones'=>['Observaciones','textarea',false,1000],
        ]],
        'viaje' => ['table'=>'viaje','pk'=>'id_viaje','title'=>'Viajes','fields'=>[
            'id_vehiculo'=>['Vehículo','select',true,11,'vehiculos'],
            'id_chofer'=>['Chofer','select',false,11,'choferes'],
            'id_ueb'=>['UEB','select',true,11,'uebs'],
            'fecha_salida'=>['Fecha y hora de salida','datetime-local',true,30],
            'origen'=>['Origen','text',true,150],
            'destino'=>['Destino','text',true,150],
            'municipio_origen'=>['Municipio de origen','text',false,100],
            'municipio_destino'=>['Municipio de destino','text',false,100],
            'observaciones'=>['Observaciones','textarea',false,1000],
        ]],
        'precio' => ['table'=>'precio_combustible','pk'=>'id_precio','title'=>'Precios de combustible','fields'=>[
            'tipo_combustible'=>['Combustible','select',true,20,['Diesel'=>'Diésel','Gasolina'=>'Gasolina']],
            'precio_litro'=>['Precio por litro (CUP)','number',true,20],
            'fecha_vigencia'=>['Fecha de vigencia','date',true,10],
        ]],
        'usuario' => ['table'=>'usuario','pk'=>'id_usuario','title'=>'Usuarios','fields'=>[
            'nombre_usuario'=>['Nombre de usuario','text',true,50],
            'contrasena'=>['Contraseña (dejar vacía para conservarla)','password',false,255],
            'id_rol'=>['Rol','select',true,11,'roles'],
            'id_ueb'=>['UEB','select',false,11,'uebs'],
        ]],
    ];

    /**
     * Mapa de tarjetas activas y combustible del vehículo asociado.
     */
    private function tarjetasInfo(): array
    {
        $rows = \Config\Database::connect()->table('tarjeta t')
            ->select('t.id_tarjeta, v.tipo_combustible, v.chapa')
            ->join('vehiculo v', 'v.id_vehiculo=t.id_vehiculo')
            ->where('t.estado', 'ACTIVA')
            ->get()->getResultArray();

        $info = [];
        foreach ($rows as $row) {
            $info[(string) $row['id_tarjeta']] = [
                'tipo' => $row['tipo_combustible'],
                'chapa' => $row['chapa'],
            ];
        }
        return $info;
    }

    protected function layout(): array
    {
        $h=['head_data_tables'=>view('head_data_tables')];
        $s=['scripts_data_tables'=>view('scripts_data_tables'),'scripts_data_tables_function'=>view('scripts_data_tables_function')];
        return ['head'=>view('1_head',$h),'body'=>view('2_body'),'topmenu'=>view('3_topmenu'),
            'left_menu'=>view('4_left_menu'),'control_sidebar'=>view('control_sidebar'),
            'footer'=>view('footer'),'fin'=>view('fin'),'scripts'=>view('scripts',$s)];
    }

    private function config(string $mod): array
    {
        if (!isset($this->cfg[$mod])) throw new \CodeIgniter\Exceptions\PageNotFoundException('Módulo no encontrado');
        return $this->cfg[$mod];
    }

    private function options(string $source): array
    {
        $db=\Config\Database::connect();
        return match($source) {
            'vehiculos' => array_column($db->table('vehiculo')->select("id_vehiculo, CONCAT(chapa,' - ',marca,' ',modelo,' (',IF(tipo_combustible='Diesel','Diésel','Gasolina'),')') AS etiqueta")->where('activo',1)->orderBy('chapa')->get()->getResultArray(),'etiqueta','id_vehiculo'),
            'uebs' => array_column($db->table('ueb')->select('id_ueb,nombre_ueb')->where('activo',1)->orderBy('nombre_ueb')->get()->getResultArray(),'nombre_ueb','id_ueb'),
            'choferes' => array_column($db->table('chofer')->select('id_chofer,nombre_completo')->where('activo',1)->orderBy('nombre_completo')->get()->getResultArray(),'nombre_completo','id_chofer'),
            'tarjetas' => array_column(
                $db->table('tarjeta t')
                    ->select("t.id_tarjeta, CONCAT(t.numero_tarjeta, ' - ', v.chapa, ' (', IF(v.tipo_combustible='Diesel','Diésel','Gasolina'), ')') AS etiqueta")
                    ->join('vehiculo v','v.id_vehiculo=t.id_vehiculo')
                    ->where('t.estado','ACTIVA')
                    ->orderBy('t.numero_tarjeta')
                    ->get()->getResultArray(),
                'etiqueta',
                'id_tarjeta'
            ),
            'tipos' => array_column($db->table('tipo_movimiento')->select('id_tipo_movimiento,nombre')->orderBy('nombre')->get()->getResultArray(),'nombre','id_tipo_movimiento'),
            'roles' => array_column($db->table('rol')->select('id_rol,nombre_rol')->orderBy('nivel_permiso','DESC')->get()->getResultArray(),'nombre_rol','id_rol'),
            default => [],
        };
    }

    protected function mostrarModulo(string $mod)
    {
        if ($mod==='auditoria') {
            $rows=(new auditoriaModel())->getRecientes(300);
            $title='Auditoría del sistema'; $pk='id_log'; $actions=false;
        } elseif ($mod==='movimiento') {
            $rows=(new movimientoCombustibleModel())->select('
                    movimiento_combustible.id_movimiento,
                    movimiento_combustible.fecha_hora,
                    movimiento_combustible.estado,
                    movimiento_combustible.tipo_combustible,
                    movimiento_combustible.litros,
                    movimiento_combustible.importe,
                    movimiento_combustible.kilometros_recorridos,
                    movimiento_combustible.observaciones,
                    tarjeta.numero_tarjeta,
                    tarjeta_destino.numero_tarjeta AS tarjeta_destino_numero,
                    vehiculo.chapa,
                    vehiculo.tipo_combustible AS vehiculo_tipo_combustible,
                    tipo_movimiento.nombre AS tipo_nombre,
                    chofer.nombre_completo AS chofer_nombre
                ')
                ->join('tarjeta','tarjeta.id_tarjeta=movimiento_combustible.id_tarjeta')
                ->join('tarjeta tarjeta_destino','tarjeta_destino.id_tarjeta=movimiento_combustible.id_tarjeta_destino','left')
                ->join('vehiculo','vehiculo.id_vehiculo=movimiento_combustible.id_vehiculo','left')
                ->join('tipo_movimiento','tipo_movimiento.id_tipo_movimiento=movimiento_combustible.id_tipo_movimiento')
                ->join('chofer','chofer.id_chofer=movimiento_combustible.id_chofer','left')
                ->orderBy('movimiento_combustible.fecha_hora','DESC')->findAll();
            $title='Movimientos de combustible'; $pk='id_movimiento'; $actions=true;
            $pendientesCount=(new movimientoCombustibleModel())->where('estado','PENDIENTE')->countAllResults();
        } elseif ($mod==='cierre') {
            $rows=(new cierreMensualModel())->select('cierre_mensual.*, ueb.nombre_ueb, usuario.nombre_usuario')
                ->join('ueb','ueb.id_ueb=cierre_mensual.id_ueb')->join('usuario','usuario.id_usuario=cierre_mensual.id_usuario_cierra')
                ->orderBy('periodo','DESC')->findAll();
            $title='Cierres mensuales'; $pk='id_cierre'; $actions=true;
        } else {
            $c=$this->config($mod); $title=$c['title']; $pk=$c['pk']; $actions=true;
            $db=\Config\Database::connect();
            $query=$db->table($c['table']);
            if ($mod==='tarjeta') {
                $query=$db->table('tarjeta t')->select("
                    t.*,
                    v.chapa AS vehiculo,
                    v.tipo_combustible,
                    ue.nombre_ueb AS ueb,
                    (SELECT s.estado FROM solicitud_desvinculacion_tarjeta s
                     WHERE s.id_tarjeta=t.id_tarjeta AND s.estado='PENDIENTE'
                     ORDER BY s.id_solicitud DESC LIMIT 1) AS solicitud_estado
                ")
                    ->join('vehiculo v','v.id_vehiculo=t.id_vehiculo','left')
                    ->join('ueb ue','ue.id_ueb=t.id_ueb');
            } elseif ($mod==='usuario') {
                $query=$db->table('usuario u')->select('u.id_usuario,u.nombre_usuario,u.id_rol,r.nombre_rol,u.id_ueb,ue.nombre_ueb,u.activo')
                    ->join('rol r','r.id_rol=u.id_rol')->join('ueb ue','ue.id_ueb=u.id_ueb','left');
            } elseif ($mod==='viaje') {
                $query=$db->table('viaje vi')->select('
                    vi.id_viaje, v.chapa, v.tipo_combustible AS vehiculo_tipo_combustible, c.nombre_completo AS chofer_nombre,
                    u.nombre_ueb, vi.fecha_salida, vi.fecha_llegada,
                    vi.origen, vi.destino, vi.kilometros_recorridos,
                    vi.carga_transportada_t, vi.estado_autorizacion, vi.motivo_rechazo,
                    vi.id_usuario_registra, vi.fecha_autorizacion,
                    ua.nombre_usuario AS autorizado_por, ur.nombre_usuario AS solicitado_por,
                    mc.litros AS litros_consumidos
                ')
                    ->join('vehiculo v','v.id_vehiculo=vi.id_vehiculo')
                    ->join('chofer c','c.id_chofer=vi.id_chofer','left')
                    ->join('ueb u','u.id_ueb=vi.id_ueb')
                    ->join('usuario ua','ua.id_usuario=vi.id_usuario_autoriza','left')
                    ->join('usuario ur','ur.id_usuario=vi.id_usuario_registra','left')
                    ->join('movimiento_combustible mc','mc.id_viaje=vi.id_viaje AND mc.estado=\'APROBADO\'','left');
            }
            if ($mod==='tarjeta' && $this->request->getGet('estado')) $query->where('estado',$this->request->getGet('estado'));
            if ($mod==='viaje' && $this->request->getGet('estado')==='abiertos') $query->where('vi.fecha_llegada',null);
            if ($mod==='viaje' && $this->request->getGet('estado')==='pendientes') $query->where('vi.estado_autorizacion','PENDIENTE');
            $orden=$mod==='viaje'?'vi.id_viaje':$pk;
            $rows=$query->orderBy($orden,'DESC')->get()->getResultArray();
            if ($mod==='tarjeta') foreach($rows as &$r) {
                $vehiculo=$db->table('vehiculo')->select('chapa,tipo_combustible')->where('id_vehiculo',$r['id_vehiculo'])->get()->getRowArray();
                $r['vehiculo']=$vehiculo['chapa'] ?? '—';
                $r['tipo_combustible']=$vehiculo['tipo_combustible'] ?? null;
                $r['ueb']=$db->table('ueb')->select('nombre_ueb')->where('id_ueb',$r['id_ueb'])->get()->getRow('nombre_ueb');
            }
        }
        $viajesPendientesCount = $mod==='viaje' ? (new viajeModel())->where('estado_autorizacion','PENDIENTE')->countAllResults() : 0;
        $solicitudesTarjetaPendientes = $mod==='tarjeta' ? \Config\Database::connect()->table('solicitud_desvinculacion_tarjeta')->where('estado','PENDIENTE')->countAllResults() : 0;
        $d=$this->layout(); $d+=['mod'=>$mod,'titulo'=>$title,'rows'=>$rows,'pk'=>$pk,'actions'=>$actions,'pendientesCount'=>$pendientesCount??0,'viajesPendientesCount'=>$viajesPendientesCount,'solicitudesTarjetaPendientes'=>$solicitudesTarjetaPendientes];
        return view('modulo/listado',$d);
    }

    protected function nuevoModulo(string $mod)
    {
        $c=$this->config($mod); $d=$this->layout();
        $d+=['mod'=>$mod,'titulo'=>$c['title'],'config'=>$c,'registro'=>[],'options'=>[],'modo'=>'crear'];
        foreach($c['fields'] as $f) if(is_string($f[4]??null)) $d['options'][$f[4]]=$this->options($f[4]);
        if ($mod === 'movimiento') $d['tarjetasInfo'] = $this->tarjetasInfo();
        return view('modulo/formulario',$d);
    }

    protected function guardarModulo(string $mod)
    {
        return $this->persistir($mod,null);
    }

    protected function editarModulo(string $mod,int $id)
    {
        if ($mod === 'tarjeta') return redirect()->to('tarjeta_mostrar')->with('error', 'Las tarjetas no se editan directamente. Para desvincularlas utilice la solicitud del Director Técnico y la aprobación del Director.');
        if ($mod === 'viaje') return redirect()->to('viaje_mostrar')->with('error', 'Los viajes no se editan como movimientos comunes; use la acción Cerrar viaje.');
        $c=$this->config($mod); $row=\Config\Database::connect()->table($c['table'])->where($c['pk'],$id)->get()->getRowArray();
        if(!$row) return redirect()->to($mod.'_mostrar')->with('error','El registro no existe.');
        if ($mod==='tarjeta') return redirect()->to('tarjeta_mostrar')->with('error','Las tarjetas se conservan para proteger el historial. Utilice la desvinculación autorizada.');
        $d=$this->layout(); $d+=['mod'=>$mod,'titulo'=>$c['title'],'config'=>$c,'registro'=>$row,'options'=>[],'modo'=>'editar'];
        foreach($c['fields'] as $f) if(is_string($f[4]??null)) $d['options'][$f[4]]=$this->options($f[4]);
        if ($mod === 'movimiento') $d['tarjetasInfo'] = $this->tarjetasInfo();
        return view('modulo/formulario',$d);
    }

    protected function actualizarModulo(string $mod,int $id)
    {
        if ($mod === 'tarjeta') return redirect()->to('tarjeta_mostrar')->with('error', 'La asociación y el estado de una tarjeta solo pueden cambiar mediante el proceso de desvinculación autorizado.');
        if ($mod === 'viaje') return redirect()->to('viaje_mostrar')->with('error', 'Para registrar la llegada y el consumo debe utilizar la acción Cerrar viaje.');
        return $this->persistir($mod,$id);
    }

    private function persistir(string $mod,?int $id)
    {
        $c=$this->config($mod); $data=[];
        foreach($c['fields'] as $key=>$f) {
            $v=$this->request->getPost($key);
            if($key==='contrasena' && $id && trim((string)$v)==='') continue;
            if (in_array($key, ['fecha_salida', 'fecha_llegada', 'fecha_hora'], true)) {
                // Normaliza las dos formas admitidas por HTML datetime-local:
                // Y-m-dTH:i y Y-m-dTH:i:s. MySQL almacena DATETIME como Y-m-d H:i:s.
                $valorOriginal = trim((string) $v);
                $valorNormalizado = null;

                if ($valorOriginal !== '') {
                    $valorFecha = str_replace('T', ' ', $valorOriginal);

                    foreach (['Y-m-d H:i:s', 'Y-m-d H:i'] as $formato) {
                        $fecha = \DateTime::createFromFormat('!' . $formato, $valorFecha);
                        $erroresFecha = \DateTime::getLastErrors();

                        $fechaValida = $fecha !== false
                            && ($erroresFecha === false
                                || ($erroresFecha['warning_count'] === 0 && $erroresFecha['error_count'] === 0))
                            && $fecha->format($formato) === $valorFecha;

                        if ($fechaValida) {
                            $valorNormalizado = $fecha->format('Y-m-d H:i:s');
                            break;
                        }
                    }
                }

                // Si no se pudo interpretar, se conserva el original para que la validación lo rechace.
                $v = $valorNormalizado ?? ($valorOriginal === '' ? null : $valorOriginal);
            }
            if($v==='') $v=null;
            $data[$key]=$v;
        }
        $rules=[];
        foreach($c['fields'] as $key=>$f) {
            $r=($f[2]?'required':'permit_empty').'|max_length['.$f[3].']';
            if(($f[1]??'')==='number') $r=($f[2]?'required':'permit_empty').'|decimal|greater_than_equal_to[0]';
            if($key==='litros'||$key==='precio_litro') $r='required|decimal|greater_than[0]';
            if($key==='numero_viajes') $r='permit_empty|integer|greater_than_equal_to[0]';
            if($key==='nombre_ueb'||$key==='origen'||$key==='destino') $r='required|min_length[2]|max_length['.$f[3].']';
            if($key==='id_vehiculo'||$key==='id_ueb'||$key==='id_chofer'||$key==='id_rol'||$key==='id_tarjeta'||$key==='id_tipo_movimiento'||$key==='id_tarjeta_destino') $r=($f[2]?'required':'permit_empty').'|integer';
            if($key==='fecha_vigencia') $r='required|valid_date[Y-m-d]';
            if($key==='fecha_salida'||$key==='fecha_llegada'||$key==='fecha_hora') $r=($f[2]?'required':'permit_empty').'|valid_date';
            if($key==='nombre_usuario') $r='required|min_length[3]|max_length[50]';
            if($key==='contrasena' && !$id) $r='required|min_length[8]|max_length[255]';
            if($key==='contrasena' && $id) $r='permit_empty|min_length[8]|max_length[255]';
            if($f[1]==='select' && is_array($f[4]??null)) $r.= '|in_list['.implode(',',array_keys($f[4])).']';
            $rules[$key]=$r;
        }
        if($mod==='tarjeta') $rules['numero_tarjeta']='required|max_length[30]|regex_match[/^[0-9]+$/]';
        if(!$this->validate($rules)) return redirect()->back()->withInput()->with('errors',$this->validator->getErrors());
        if($mod==='usuario' && !empty($data['contrasena']) && $data['contrasena']!==$this->request->getPost('confirmar_contrasena'))
            return redirect()->back()->withInput()->with('errors',['confirmar_contrasena'=>'Las contraseñas no coinciden.']);
        $db=\Config\Database::connect(); $table=$c['table']; $pk=$c['pk'];
        if($mod==='movimiento') {
            if ($id !== null) return redirect()->to('movimiento_mostrar')->with('error','Los movimientos no se editan después de registrarse; registre una operación correctiva autorizada.');

            $db = \Config\Database::connect();
            $tarjeta = $db->table('tarjeta t')
                ->select('t.estado, v.tipo_combustible, v.chapa')
                ->join('vehiculo v','v.id_vehiculo=t.id_vehiculo')
                ->where('t.id_tarjeta',$data['id_tarjeta'])
                ->get()->getRowArray();

            if (!$tarjeta || $tarjeta['estado'] !== 'ACTIVA') {
                return redirect()->back()->withInput()->with('errors',['id_tarjeta'=>'La tarjeta origen no existe o no está activa.']);
            }
            if (($data['tipo_combustible'] ?? '') !== $tarjeta['tipo_combustible']) {
                return redirect()->back()->withInput()->with('errors',[
                    'tipo_combustible'=>'El combustible seleccionado no coincide con el vehículo asociado a la tarjeta origen ('.($tarjeta['tipo_combustible'] === 'Diesel' ? 'Diésel' : 'Gasolina').').'
                ]);
            }

            $tipoMovimiento = $db->table('tipo_movimiento')->select('nombre')
                ->where('id_tipo_movimiento',$data['id_tipo_movimiento'])->get()->getRow('nombre');

            if ($tipoMovimiento !== 'Consumo') {
                $data['id_chofer'] = null;
                $data['kilometros_recorridos'] = null;
                $data['numero_viajes'] = 0;
                $data['carga_transportada_t'] = 0;
            }
            if ($tipoMovimiento !== 'Transferencia') $data['id_tarjeta_destino'] = null;

            if ($tipoMovimiento === 'Transferencia') {
                if (empty($data['id_tarjeta_destino'])) {
                    return redirect()->back()->withInput()->with('errors',['id_tarjeta_destino'=>'Seleccione la tarjeta destino de la transferencia.']);
                }
                $destino = $db->table('tarjeta t')
                    ->select('t.estado, v.tipo_combustible, v.chapa')
                    ->join('vehiculo v','v.id_vehiculo=t.id_vehiculo')
                    ->where('t.id_tarjeta',$data['id_tarjeta_destino'])
                    ->get()->getRowArray();

                if (!$destino || $destino['estado'] !== 'ACTIVA') {
                    return redirect()->back()->withInput()->with('errors',['id_tarjeta_destino'=>'La tarjeta destino no existe o no está activa.']);
                }
                if ($destino['tipo_combustible'] !== $data['tipo_combustible']) {
                    return redirect()->back()->withInput()->with('errors',[
                        'id_tarjeta_destino'=>'No se puede transferir combustible entre tarjetas de distinto tipo (Diésel/Gasolina).'
                    ]);
                }
            }

            try {
                $fecha = substr((string) $data['fecha_hora'], 0, 10);
                $data['importe'] = (new precioCombustibleModel())->calcularImporte((float) $data['litros'], $data['tipo_combustible'], $fecha);
                $data['id_usuario_registra'] = (int) session('id');
                $newId = (new movimientoCombustibleModel())->registrar($data);
                if (!$newId) return redirect()->back()->withInput()->with('error','No se pudo registrar el movimiento.');
                (new auditoriaModel())->registrar((int) session('id'),'INSERT','movimiento_combustible',['id'=>$newId,'datos'=>$data]);
                return redirect()->to('movimiento_mostrar')->with('mensaje','Movimiento registrado como PENDIENTE de aprobación. Combustible: '.($data['tipo_combustible'] === 'Diesel' ? 'Diésel' : 'Gasolina').'. El saldo no cambia hasta su aprobación.');
            } catch (\Throwable $e) {
                return redirect()->back()->withInput()->with('error',$e->getMessage());
            }
        }
        if($mod==='usuario') {
            if(isset($data['contrasena'])) $data['contrasena']=(new usuarioModel())->hashear((string)$data['contrasena']);
            if($id && !isset($data['contrasena'])) unset($data['contrasena']);
        }
        $unique=['tarjeta'=>['numero_tarjeta'],'precio'=>['tipo_combustible','fecha_vigencia'],'usuario'=>['nombre_usuario'],'ueb'=>['codigo_reeup']];
        foreach($unique[$mod]??[] as $col) if(!empty($data[$col])) {
            $q=$db->table($table)->where($col,$data[$col]); if($id)$q->where($pk.' !=',$id);
            if($q->countAllResults()>0) return redirect()->back()->withInput()->with('errors',[$col=>'El valor ya está registrado.']);
        }
        if($mod==='ueb' && !$id) $data['activo']=1;
        $referencias=['id_vehiculo'=>'vehiculo','id_ueb'=>'ueb','id_chofer'=>'chofer','id_tarjeta'=>'tarjeta','id_tarjeta_destino'=>'tarjeta','id_tipo_movimiento'=>'tipo_movimiento','id_rol'=>'rol'];
        $claves=['vehiculo'=>'id_vehiculo','ueb'=>'id_ueb','chofer'=>'id_chofer','tarjeta'=>'id_tarjeta','tipo_movimiento'=>'id_tipo_movimiento','rol'=>'id_rol'];
        foreach($referencias as $campo=>$tabla) if(!empty($data[$campo])) {
            if($db->table($tabla)->where($claves[$tabla],$data[$campo])->countAllResults()===0)
                return redirect()->back()->withInput()->with('errors',[$campo=>'La referencia seleccionada no existe.']);
        }
        if($mod==='tarjeta') {
            $veh=$db->table('vehiculo')->where('id_vehiculo',$data['id_vehiculo'])->get()->getRowArray();
            if(!$veh || (int)$veh['id_ueb']!==(int)$data['id_ueb']) return redirect()->back()->withInput()->with('errors',['id_ueb'=>'La UEB debe coincidir con la asignada al vehículo.']);
            if(($data['estado']??'')==='ACTIVA') {
                $q=$db->table('tarjeta')->where('id_vehiculo',$data['id_vehiculo'])->where('estado','ACTIVA');
                if($id) $q->where('id_tarjeta !=',$id);
                if($q->countAllResults()>0) return redirect()->back()->withInput()->with('errors',['id_vehiculo'=>'El vehículo ya tiene una tarjeta activa asignada.']);
            }
        }
        if($mod==='viaje' && !empty($data['fecha_llegada']) && strtotime($data['fecha_llegada'])<strtotime($data['fecha_salida'])) return redirect()->back()->withInput()->with('errors',['fecha_llegada'=>'La llegada no puede ser anterior a la salida.']);
        if($mod==='viaje' && $id && empty($data['fecha_llegada'])) {
            $conflicto=$db->table('viaje')->where('id_vehiculo',$data['id_vehiculo'])->where('fecha_llegada',null)->where('id_viaje !=',$id)->countAllResults();
            if($conflicto>0) return redirect()->back()->withInput()->with('errors',['id_vehiculo'=>'El vehículo ya tiene otro viaje abierto.']);
        }
        if ($mod==='viaje' && !$id) $data['id_usuario_registra'] = (int) session('id');
        $before=$id?$db->table($table)->where($pk,$id)->get()->getRowArray():null;
        if($mod==='viaje' && !$id) {
            try { $newId=(new viajeModel())->registrar($data); }
            catch(\Throwable $e) { return redirect()->back()->withInput()->with('error',$e->getMessage()); }
            $ok=(bool)$newId;
        } else {
            $ok=$id?$db->table($table)->where($pk,$id)->update($data):$db->table($table)->insert($data);
            $newId=$id??$db->insertID();
        }
        if(!$ok) return redirect()->back()->withInput()->with('error','No se pudo guardar el registro. Verifique los datos y las relaciones.');
        $auditBefore=$before; $auditData=$data;
        if($mod==='usuario') { if(is_array($auditBefore)) unset($auditBefore['contrasena']); unset($auditData['contrasena']); }
        (new auditoriaModel())->registrar((int)session('id'),$id?'UPDATE':'INSERT',$table,['id'=>$newId,'antes'=>$auditBefore,'datos'=>$auditData]);
        return redirect()->to($mod.'_mostrar')->with('mensaje','Registro '.($id?'actualizado':'creado').' correctamente.');
    }

    protected function eliminarModulo(string $mod,int $id)
    {
        $c=$this->config($mod); $db=\Config\Database::connect(); $pk=$c['pk']; $row=$db->table($c['table'])->where($pk,$id)->get()->getRowArray();
        if(!$row) return redirect()->to($mod.'_mostrar')->with('error','El registro no existe.');
        if ($mod==='tarjeta') return redirect()->to('tarjeta_mostrar')->with('error','Las tarjetas se conservan para proteger el historial. Utilice la desvinculación autorizada.')

        $checks=[
            'ueb'=>['vehiculo'=>'id_ueb','chofer'=>'id_ueb','tarjeta'=>'id_ueb','usuario'=>'id_ueb','viaje'=>'id_ueb','cierre_mensual'=>'id_ueb'],
            'tarjeta'=>['movimiento_combustible'=>'id_tarjeta'],
            'viaje'=>['movimiento_combustible'=>'id_viaje'],
            'precio'=>[],
            'usuario'=>['auditoria'=>'id_usuario','movimiento_combustible'=>'id_usuario_registra','cierre_mensual'=>'id_usuario_cierra'],
        ];
        if($mod==='ueb') {
            $result=(new uebModel())->eliminarSeguro($id);
            if(!$result['ok']) return redirect()->to('ueb_mostrar')->with('error',$result['mensaje']);
            (new auditoriaModel())->registrar((int)session('id'),'DELETE','ueb',['id'=>$id,'antes'=>$row]);
            return redirect()->to('ueb_mostrar')->with('mensaje',$result['mensaje']);
        }
        foreach($checks[$mod]??[] as $t=>$col) if($db->table($t)->where($col,$id)->countAllResults()>0)
            return redirect()->to($mod.'_mostrar')->with('error','No se puede eliminar: existen registros relacionados. Se conserva la integridad histórica.');
        if($mod==='tarjeta' && $db->table('movimiento_combustible')->where('id_tarjeta_destino',$id)->countAllResults()>0)
            return redirect()->to('tarjeta_mostrar')->with('error','No se puede eliminar: la tarjeta aparece como destino de transferencias históricas.');
        if($mod==='usuario' && $db->table('movimiento_combustible')->where('id_usuario_aprueba',$id)->countAllResults()>0)
            return redirect()->to('usuario_mostrar')->with('error','No se puede eliminar: el usuario figura como aprobador en movimientos históricos.');
        if($mod==='precio') {
            $p=$row;
            $uso=$db->table('movimiento_combustible m')
                ->where('m.tipo_combustible',$p['tipo_combustible'])
                ->where('m.fecha_hora >=',$p['fecha_vigencia'].' 00:00:00')
                ->countAllResults();
            if($uso>0) return redirect()->to('precio_mostrar')->with('error','No se elimina este precio: existen movimientos desde su fecha de vigencia que dependen del histórico tarifario.');
        }
        if($mod==='movimiento') {
            $m=(new movimientoCombustibleModel())->find($id);
            if($m && $m['estado']==='APROBADO') return redirect()->to('movimiento_mostrar')->with('error','No se elimina un movimiento aprobado porque ya afectó los saldos.');
            (new movimientoCombustibleModel())->delete($id);
        } else $db->table($c['table'])->where($pk,$id)->delete();
        $auditRow=$row; if($mod==='usuario') unset($auditRow['contrasena']);
        (new auditoriaModel())->registrar((int)session('id'),'DELETE',$c['table'],['id'=>$id,'antes'=>$auditRow]);
        return redirect()->to($mod.'_mostrar')->with('mensaje','Registro eliminado correctamente.');
    }

    public function pendientes()
    {
        $d=$this->layout(); $d+=['mod'=>'movimiento','titulo'=>'Movimientos pendientes','rows'=>(new movimientoCombustibleModel())->getPendientes(),'pk'=>'id_movimiento','actions'=>true];
        return view('modulo/listado',$d);
    }

    public function aprobar(int $id)
    {
        if (!in_array((int) session('rol'), [80,90,100], true)) return redirect()->to('inicio')->with('error','No tiene permisos para autorizar movimientos.');
        try { (new movimientoCombustibleModel())->aprobar($id,(int)session('id')); (new auditoriaModel())->registrar((int)session('id'),'APPROVE','movimiento_combustible',['id'=>$id]); return redirect()->to('movimiento_pendientes')->with('mensaje','Movimiento aprobado y saldo actualizado.'); }
        catch(\Throwable $e) { return redirect()->back()->with('error',$e->getMessage()); }
    }

    public function rechazar(int $id)
    {
        if (!in_array((int) session('rol'), [80,90,100], true)) return redirect()->to('inicio')->with('error','No tiene permisos para rechazar movimientos.');
        $motivo=trim((string)$this->request->getPost('motivo'));
        try { (new movimientoCombustibleModel())->rechazar($id,(int)session('id'),$motivo); (new auditoriaModel())->registrar((int)session('id'),'REJECT','movimiento_combustible',['id'=>$id,'motivo'=>$motivo]); return redirect()->to('movimiento_pendientes')->with('mensaje','Movimiento rechazado.'); }
        catch(\Throwable $e) { return redirect()->back()->with('error',$e->getMessage()); }
    }

    public function reporte()
    {
        $mes=(int)($this->request->getGet('mes')?:date('n')); $anio=(int)($this->request->getGet('anio')?:date('Y'));
        $rows=(new movimientoCombustibleModel())->getConsumoMensual($mes,$anio);
        $d=$this->layout(); $d+=['titulo'=>'Reporte SIEN 0009-08','mes'=>$mes,'anio'=>$anio,'resumen'=>$rows,'bc3'=>(new viajeModel())->getParaBC3($mes,$anio),'bc4'=>(new viajeModel())->getParaBC4($mes,$anio)];
        return view('modulo/reporte',$d);
    }

    public function rendimiento()
    {
        $id=(int)$this->request->getGet('id_vehiculo'); $desde=$this->request->getGet('desde')?:date('Y-m-01'); $hasta=$this->request->getGet('hasta')?:date('Y-m-d');
        $d=$this->layout(); $d+=['titulo'=>'Rendimiento por vehículo','vehiculos'=>(new \App\Models\vehiculoModel())->getActivos(),'resultado'=>$id?(new movimientoCombustibleModel())->getRendimientoPorVehiculo($id,$desde,$hasta):null,'idVehiculo'=>$id,'desde'=>$desde,'hasta'=>$hasta];
        return view('modulo/rendimiento',$d);
    }

    public function cierreNuevo()
    {
        $d=$this->layout(); $d+=['titulo'=>'Cerrar periodo mensual','uebs'=>(new uebModel())->getActivas()];
        return view('modulo/cierre_formulario',$d);
    }

    /**
     * Búsqueda global de vehículos, tarjetas, choferes, UEB y usuarios.
     * Devuelve únicamente datos de presentación; nunca credenciales.
     */
    public function buscar()
    {
        $q=trim((string)$this->request->getGet('q'));
        if(mb_strlen($q)<2) return $this->response->setJSON(['results'=>[]]);
        $db=\Config\Database::connect();
        $like='%'.$q.'%'; $results=[];
        $rows=$db->table('vehiculo')->select('id_vehiculo,chapa,marca,modelo,tipo_combustible')->groupStart()->like('chapa',$q)->orLike('marca',$q)->orLike('modelo',$q)->groupEnd()->limit(5)->get()->getResultArray();
        foreach($rows as $r) $results[]=['title'=>$r['chapa'],'detail'=>'Vehículo · '.trim(($r['marca']??'').' '.($r['modelo']??'')).' · '.($r['tipo_combustible']==='Diesel'?'Diésel':'Gasolina'),'url'=>base_url('vehiculo_editar/'.$r['id_vehiculo'])];
        $rows=$db->table('tarjeta')->select('id_tarjeta,numero_tarjeta,estado')->like('numero_tarjeta',$q)->limit(5)->get()->getResultArray();
        foreach($rows as $r) $results[]=['title'=>$r['numero_tarjeta'],'detail'=>'Tarjeta magnética · '.$r['estado'],'url'=>base_url(((int)session('rol')>=80?'tarjeta_editar/'.$r['id_tarjeta']:'tarjeta_mostrar'))];
        $rows=$db->table('chofer')->select('id_chofer,nombre_completo,carnet_identidad')->groupStart()->like('nombre_completo',$q)->orLike('carnet_identidad',$q)->groupEnd()->limit(5)->get()->getResultArray();
        foreach($rows as $r) $results[]=['title'=>$r['nombre_completo'],'detail'=>'Chofer · CI '.$r['carnet_identidad'],'url'=>base_url('chofer_editar/'.$r['id_chofer'])];
        if((int)session('rol')>=80) {
            $rows=$db->table('ueb')->select('id_ueb,nombre_ueb')->like('nombre_ueb',$q)->limit(5)->get()->getResultArray();
            foreach($rows as $r) $results[]=['title'=>$r['nombre_ueb'],'detail'=>'UEB','url'=>base_url(((int)session('rol')>=90?'ueb_editar/'.$r['id_ueb']:'ueb_mostrar'))];
        }
        if((string)session('rol')==='100') {
            $rows=$db->table('usuario')->select('id_usuario,nombre_usuario')->like('nombre_usuario',$q)->limit(5)->get()->getResultArray();
            foreach($rows as $r) $results[]=['title'=>$r['nombre_usuario'],'detail'=>'Usuario','url'=>base_url('perfil_mostrar/'.$r['id_usuario'])];
        }
        return $this->response->setJSON(['results'=>array_slice($results,0,10)]);
    }

    public function perfilMostrar(int $id)
    {
        if ($id !== (int)session('id') && (int)session('rol') !== 100) return redirect()->to('inicio')->with('error','No tiene permiso para consultar ese perfil.');
        $usuario=(new usuarioModel())->select('usuario.id_usuario, usuario.nombre_usuario, usuario.id_ueb, rol.nombre_rol, ueb.nombre_ueb')
            ->join('rol','rol.id_rol=usuario.id_rol')->join('ueb','ueb.id_ueb=usuario.id_ueb','left')->find($id);
        if(!$usuario) return redirect()->to('inicio')->with('error','El usuario no existe.');
        $fotos=glob(FCPATH.'img/personas/usuario_'.$id.'.*') ?: []; $fotoPerfil=$fotos?basename($fotos[0]):'muestra.png';
        $d=$this->layout(); $d+=['titulo'=>'Mi perfil','usuarioPerfil'=>$usuario,'fotoPerfil'=>$fotoPerfil];
        return view('modulo/perfil',$d);
    }

    public function perfilEditar(int $id)
    {
        if ($id !== (int)session('id') && (int)session('rol') !== 100) return redirect()->to('inicio')->with('error','No tiene permiso para editar ese perfil.');
        $usuario=(new usuarioModel())->find($id);
        if(!$usuario) return redirect()->to('inicio')->with('error','El usuario no existe.');
        $fotos=glob(FCPATH.'img/personas/usuario_'.$id.'.*') ?: []; $fotoPerfil=$fotos?basename($fotos[0]):'muestra.png';
        $d=$this->layout(); $d+=['titulo'=>'Editar perfil','usuarioPerfil'=>$usuario,'fotoPerfil'=>$fotoPerfil];
        return view('modulo/perfil_formulario',$d);
    }

    public function perfilActualizar(int $id)
    {
        if ($id !== (int)session('id') && (int)session('rol') !== 100) return redirect()->to('inicio')->with('error','No tiene permiso para editar ese perfil.');
        $model=new usuarioModel(); $antes=$model->find($id);
        if(!$antes) return redirect()->to('inicio')->with('error','El usuario no existe.');
        $nombreNuevo=trim((string)$this->request->getPost('nombre_usuario'));
        $rules=['nombre_usuario'=>'required|min_length[3]|max_length[50]'];
        if($nombreNuevo!==$antes['nombre_usuario']) $rules['nombre_usuario'].='|is_unique[usuario.nombre_usuario]';
        $password=(string)$this->request->getPost('contrasena');
        if($password!=='') {
            $rules['contrasena']='min_length[8]|max_length[255]';
            $rules['confirmar_contrasena']='required|matches[contrasena]';
        }
        if(!$this->validate($rules)) return redirect()->back()->withInput()->with('errors',$this->validator->getErrors());
        $data=['nombre_usuario'=>$nombreNuevo];
        if($password!=='') $data['contrasena']=$model->hashear($password);
        $foto=$this->request->getFile('foto_perfil');
        if($foto && $foto->getError()!==UPLOAD_ERR_NO_FILE) {
            $mime=$foto->getMimeType();
            $extensiones=['image/jpeg'=>'jpg','image/png'=>'png','image/webp'=>'webp'];
            if(!$foto->isValid() || !$foto->isImage() || !isset($extensiones[$mime]) || $foto->getSize()>2097152)
                return redirect()->back()->withInput()->with('errors',['foto_perfil'=>'La foto debe ser JPG, PNG o WEBP y no superar 2 MB.']);
            $directorio=FCPATH.'img/personas';
            if(!is_dir($directorio) && !mkdir($directorio,0755,true) && !is_dir($directorio))
                return redirect()->back()->with('error','No se pudo preparar el directorio de fotos.');
            $nombreFoto='usuario_'.$id.'.'.$extensiones[$mime];
            if(!$foto->move($directorio,$nombreFoto,true))
                return redirect()->back()->with('error','No se pudo guardar la foto de perfil.');
            foreach(glob($directorio.'/usuario_'.$id.'.*') ?: [] as $anterior)
                if(basename($anterior)!==$nombreFoto) @unlink($anterior);
            if($id===(int)session('id')) session()->set('foto',$nombreFoto);
        }
        if(!$model->update($id,$data)) return redirect()->back()->withInput()->with('errors',$model->errors());
        $auditData=$data; unset($auditData['contrasena']);
        (new auditoriaModel())->registrar((int)session('id'),'UPDATE','usuario',['id'=>$id,'perfil'=>true,'antes'=>['nombre_usuario'=>$antes['nombre_usuario']],'despues'=>$auditData]);
        if($id===(int)session('id')) session()->set(['usuario'=>$data['nombre_usuario'],'name'=>$data['nombre_usuario']]);
        return redirect()->to('perfil_mostrar/'.$id)->with('mensaje','Perfil actualizado correctamente.');
    }

    public function cierreGuardar()
    {
        try { $id=(int)$this->request->getPost('id_ueb'); $periodo=(string)$this->request->getPost('periodo'); $r=(new cierreMensualModel())->cerrar($id,$periodo,(int)session('id'),$this->request->getPost('observaciones')); if(!$r['ok']) return redirect()->back()->withInput()->with('error',$r['mensaje']); (new auditoriaModel())->registrar((int)session('id'),'CLOSE','cierre_mensual',['id'=>$r['id_cierre']]); return redirect()->to('cierre_mostrar')->with('mensaje',$r['mensaje']); }
        catch(\Throwable $e) { return redirect()->back()->with('error',$e->getMessage()); }
    }
}
