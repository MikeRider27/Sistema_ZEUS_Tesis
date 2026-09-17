<?php
require 'clases/conexion.php';

session_start();/*reanudar session*/
switch ($_REQUEST['accion']) {
     case 1:
        if (!empty(consultas::get_datos("select * from banco where ban_des='".$_REQUEST['vcar_descri']."'"))) {
            $sql="select * from banco";
            $mensaje= 'Ya existe un Banco con esa descripcion:'.$_REQUEST['vcar_descri'];
        }else {
        $sql ="insert into banco(id_banco, ban_des)"
        ."values((select coalesce(max(id_banco),0)+1 from banco),"
            ."'".$_REQUEST['vcar_descri']."')";
        $mensaje ='Guardado Exitosamente';
        }
    break;
    case 2;
        $sql = "update banco set ban_des= '".$_REQUEST['vcar_descri']."' "
                . "where id_banco=" .$_REQUEST['vcar_cod'];
        $mensaje ='Modificado Exitosamente';
        break;
    case 3;
        $sql = "delete from banco "
                . "where id_banco=" .$_REQUEST['vcar_cod'];
        $mensaje = 'Se ha Borrado Exitosamente';
        break;
}

if (consultas::ejecutar_sql($sql)) {
    $_SESSION['mensaje']=$mensaje;
    header("location:banco_index.php");
}else{
    $_SESSION['mensaje']='Error '.$sql;
    header("location:banco_index.php");
}
 ?>