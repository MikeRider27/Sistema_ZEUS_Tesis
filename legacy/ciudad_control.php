<?php
require 'clases/conexion.php';

session_start();/*reanudar session*/
switch ($_REQUEST['accion']) {
     case 1:
        if (!empty(consultas::get_datos("select * from ciudad where ciu_des='".$_REQUEST['vcar_descri']."'"))) {
            $sql="select * from ciudad";
            $mensaje= 'Ya existe una ciudad con esa descripcion:'.$_REQUEST['vcar_descri'];
        }else {
        $sql ="insert into ciudad(id_ciudad, ciu_des)"
        ."values((select coalesce(max(id_ciudad),0)+1 from ciudad),"
            ."'".$_REQUEST['vcar_descri']."')";
        $mensaje ='Guardado Exitosamente';
        }
    break;
    case 2;
        $sql = "update ciudad set ciu_des= '".$_REQUEST['vcar_descri']."' "
                . "where id_ciudad=" .$_REQUEST['vcar_cod'];
        $mensaje ='Modificado Exitosamente';
        break;
    case 3;
        $sql = "delete from ciudad "
                . "where id_ciudad=" .$_REQUEST['vcar_cod'];
        $mensaje = 'Se ha Borrado Exitosamente';
        break;
}

if (consultas::ejecutar_sql($sql)) {
    $_SESSION['mensaje']=$mensaje;
    header("location:ciudad_index.php");
}else{
    $_SESSION['mensaje']='Error '.$sql;
    header("location:ciudad_index.php");
}
 ?>