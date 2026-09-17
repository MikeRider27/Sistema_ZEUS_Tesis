<?php

require './clases/conexion.php';

session_start();

switch ($_REQUEST['accion']) {
    case 1:
        $sql = "INSERT INTO public.ord_compra(
            id_ord_compra, id_estado, fecha, id_proveedor, id_pedido, id_usu, 
            id_sucursal)
    VALUES ((select coalesce (max(id_ord_compra),0)+1 from ord_compra),2,(select current_date),
    " . $_REQUEST['vprv_cod'] . "
        ,
    " . $_REQUEST['vped_cod'] . ",
    " . $_REQUEST['vemp_cod'] . "," . $_REQUEST['v_suc'] . ");";

     $mensaje = 'Guardado Exitosamente';
        $destino = 'ordencompra_index.php';
        break;

    case 2:
//              if (!empty(consultas::get_datos("select * from detalle_pedido where id_material='"
//                      .$_REQUEST['vdep_cod']."'"))) {
//            $sql = " UPDATE detalle_pedido   SET  cantidad= 'A'
// WHERE cod_ped =" . $_REQUEST['vcod_ped'];
//           
//        }else {
            

        $sql = "INSERT INTO detalle_pedido( id_pedido, id_material, cantidad,det_orden) "
            . "VALUES "
                . "(" . $_REQUEST['vcod_ped'] . "," . $_REQUEST['vdep_cod'] . ","
            . "" . $_REQUEST['vped_cant']. ",false)";
        $mensaje = 'Guardado Exitosamente';
        $destino = 'pedido_detalles.php?vcod_ped=' . $_REQUEST['vcod_ped'];
//        }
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
