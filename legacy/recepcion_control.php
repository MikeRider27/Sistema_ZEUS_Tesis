<?php

require './clases/conexion.php';

session_start();

switch ($_REQUEST['accion']) {
    case 1:
        $sql = "INSERT INTO recepcion(
            id_recepcion, fecha, id_cliente, id_vehiculo, id_combustible, 
            id_nivel, kilometraje, key, gato, radio, herramientas, auxilio, 
            extintor, tazas, balizas, eq_sonido, id_estado, id_usu, id_sucursal)
                VALUES ((select coalesce (max(id_recepcion),0)+1 from recepcion),(SELECT CURRENT_DATE),
                " . $_REQUEST['vcli_cod'] . "," . $_REQUEST['vveh_cod'] . "," . $_REQUEST['vcom_cod'] . ","
                . "" . $_REQUEST['vni_cod'] . "," . $_REQUEST['vobs'] . ","
                . $_REQUEST['vllave'] . "," . $_REQUEST['vgato'] . "," . $_REQUEST['vrap'] . ","
                . $_REQUEST['vherr'] . "," . $_REQUEST['vaux'] . "," . $_REQUEST['vex'] . ","
                . $_REQUEST['vtaz'] . "," . $_REQUEST['vbal'] . "," . $_REQUEST['veq'] . ",2,"
                . $_REQUEST['vemp_cod'] . "," . $_REQUEST['v_suc'] . ");";
        $mensaje = 'Guardado Exitosamente';
        $destino = 'recepcion_index.php';
        break;




    case 2:
         if (!empty(consultas::get_datos("select * from recepcion where id_recepcion='".$_REQUEST['vcod_ped']."'"))) {
            $sql="select * from diagnostico";
           $mensaje = 'No se puede Anular';
        $destino = 'recepcion_index.php?vcod_ped=' . $_REQUEST['vcod_ped'];
        }else {
        $sql = " UPDATE recepcion
   SET  id_estado= 0
 WHERE id_recepcion =" . $_REQUEST['vcod_ped'];

        $mensaje = 'Anulado Exitosamente';
        $destino = 'recepcion_index.php?vcod_ped=' . $_REQUEST['vcod_ped'];
        }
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
