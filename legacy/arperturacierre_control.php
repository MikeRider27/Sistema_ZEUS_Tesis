<?php

require './clases/conexion.php';

session_start();

switch ($_REQUEST['accion']) {
    case 1:
          if (!empty(consultas::get_datos("SELECT COALESCE(MAX(id_apcica),0) AS xxx FROM aperturacierrecaja WHERE id_estado=4"))) {
            $sql="select * from aperturacierrecaja";
            $mensaje= 'Ya existe una apertura';
        }else {
        $sql = "INSERT INTO aperturacierrecaja(id_apcica, monto_inicio, monto_cierre, id_caja, id_usu, id_estado, 
            id_sucursal, fecha_inicio, hora_inicio, fecha_cierre, hora_cierre)
    VALUES ((select coalesce (max(id_apcica),0)+1 from aperturacierrecaja),
    " . $_REQUEST['vobs'] . ",null," . $_REQUEST['vmod_cod'] . "," 
            . $_REQUEST['vemp_cod'] . ",4," . $_REQUEST['v_suc'] . ",(select current_date),(select current_time),null,null);";

        $mensaje = 'Apertura Exitosa';
        $destino = 'arperturacierre_index.php';
}
        break;

    case 2:
//                     ,b,  A< 

        $sql = "INSERT INTO detalle_pedido( id_pedido, id_material, cantidad, det_orden) "
            . "VALUES "
                . "(" . $_REQUEST['vcod_ped'] . "," . $_REQUEST['vdep_cod']
                . ", split_part('" . $_REQUEST['vart_cod'] . "','_',1)::integer," . $_REQUEST['vped_cant']
                . ")";
        $mensaje = 'Guardado Exitosamente';
        $destino = 'pedidoventas_detalles.php?vcod_ped=' . $_REQUEST['vcod_ped'];
        break;

    case 6:
        $sql = " UPDATE detalle_pedidos
             SET ped_cant=" . $_REQUEST['vped_cant'] . "
                WHERE art_cod=" . $_REQUEST['vart_cod'] . " and cod_ped=" . $_REQUEST['vcod_ped'];
        $mensaje = 'Modificado Exitosamente';
        $destino = 'pedidoventas_detalles.php?vcod_ped=' . $_REQUEST['vcod_ped'];
        break;

    case 7:
        $sql = " delete from detalle_pedidos
            WHERE cod_ped=" . $_REQUEST['vcod_ped'] . " and art_cod=" . $_REQUEST['vart_cod'];
        $mensaje = 'Borrado exitosamente';
        $destino = 'pedidoventas_detalles.php?vcod_ped=' . $_REQUEST['vcod_ped'];
        break;

    case 9:
        $sql = " delete from pedido
            WHERE cod_ped=" . $_REQUEST['vvcod_ped'];
        $mensaje = 'Anulado exitosamente';
        $destino = 'pedidoventa_index.php?vcod_ped=' . $_REQUEST['vcod_ped'];
        break;
    case 10:
        $sql = " UPDATE pedido
   SET  ped_estado= 'A'
 WHERE cod_ped =" . $_REQUEST['vcod_ped'];

        $mensaje = 'Anulado Exitosamente';
        $destino = 'pedidoventa_index.php?vven_cod=' . $_REQUEST['vcod_ped'];
        break;


    case 12:
        $sql = "insert into ventas(
                ven_cod, emp_cod, cli_cod, ven_fecha, tipo_venta, ven_estado)
                VALUES ((select coalesce (max(ven_cod),0)+1 from ventas)," . $_REQUEST['vcli_cod']
                . "," . $_REQUEST['vcli_cod'] . ",'" . $_REQUEST['vped_fecha'] . "','"
                . $_REQUEST['vtipo_venta'] . "','C');";
        $mensaje = 'Guardado Exitosamente';
        $destino = 'ventas_index.php';
        break;
}

if (consultas::ejecutar_sql($sql)) {
    $_SESSION['mensaje'] = $mensaje;
    header("location:$destino");
} else {
    $_SESSION['mensaje'] = 'Error.' . $sql;
    header("location:$destino");
}
?>
