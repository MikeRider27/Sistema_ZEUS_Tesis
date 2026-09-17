<?php
require 'clases/conexion.php';

session_start();/*reanudar session*/
switch ($_REQUEST['accion']) {
    case 1:
        $sql ="INSERT INTO timbrado(
            id_timbrado, tim_numero, tim_fechainicio, tim_fechavecimiento, 
            tim_inicio, tim_ultimo, tim_actual)
   values((select coalesce(max(id_timbrado),0)+1 from timbrado),'".$_REQUEST['vnum']."','".$_REQUEST['vped_fecha1']."','".$_REQUEST['vped_fecha2']."'"
            . ",'".$_REQUEST['vobs']."','".$_REQUEST['vobs2']."','0')";
        $mensaje ='Guardado Exitosamente';
        break;
    case 2;
        $sql = "update cargo set car_descri= '".$_REQUEST['vcar_descri']."' "
                . "where car_cod=" .$_REQUEST['vcar_cod'];
        $mensaje ='Modificado Exitosamente';
        break;
    case 3;
        $sql = "delete from cargo "
                . "where car_cod=" .$_REQUEST['vcar_cod'];
        $mensaje = 'Se ha Borrado Exitosamente';
        break;
}

if (consultas::ejecutar_sql($sql)) {
    $_SESSION['mensaje']=$mensaje;
    header("location:timbrado_index.php");
}else{
    $_SESSION['mensaje']='Error '.$sql;
    header("location:timbrado_index.php");
}
 ?>