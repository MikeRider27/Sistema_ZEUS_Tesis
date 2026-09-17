<?php
require 'clases/conexion.php';

session_start();/*reanudar session*/
switch ($_REQUEST['accion']) {
     case 1:
        if (!empty(consultas::get_datos("select * from cargo where car_des='".$_REQUEST['vcar_descri']."'"))) {
            $sql="select * from cargo";
            $mensaje= 'Ya existe un cargo con esa descripcion:'.$_REQUEST['vcar_descri'];
        }else {
        $sql ="insert into cargo(id_cargo, car_des)"
        ."values((select coalesce(max(id_cargo),0)+1 from cargo),"
            ."'".$_REQUEST['vcar_descri']."')";
        $mensaje ='Guardado Exitosamente';
        }
    break;
    case 2;
        $sql = "update cargo set car_des= '".$_REQUEST['vcar_descri']."' "
                . "where id_cargo=" .$_REQUEST['vcar_cod'];
        $mensaje ='Modificado Exitosamente';
        break;
    case 3;
        $sql = "delete from cargo "
                . "where id_cargo=" .$_REQUEST['vcar_cod'];
        $mensaje = 'Se ha Borrado Exitosamente';
        break;
}

if (consultas::ejecutar_sql($sql)) {
    $_SESSION['mensaje']=$mensaje;
    header("location:cargo_index.php");
}else{
    $_SESSION['mensaje']='Error '.$sql;
    header("location:cargo_index.php");
}
 ?>