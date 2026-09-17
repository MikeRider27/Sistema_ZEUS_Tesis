<?php 
require'clases/conexion.php';


session_start();
switch ($_REQUEST['accion']){
    case 1:
        $sql = "insert into paginas (id_pag, pag_direc,pag_nombre, id_modulo) "
            . "values ((select coalesce(max(id_pag),0)+1 from paginas),' ".$_REQUEST['vpag_direc']."','".$_REQUEST['vpag_nombre']."',"
        . "".$_REQUEST['vmod_cod'].")";
        $mensaje= 'Guardado Exitosamente';
        $destino='paginas_index.php';
    break;
 case 2:
        $sql= "update paginas set id_pag=".$_REQUEST['vpag_cod'].", pag_direc='".$_REQUEST['vpag_direc']
         ."', pag_nombre='".$_REQUEST['vpag_nombre']."', id_modulo=".$_REQUEST['vmod_cod'].   "where id_pag = ".$_REQUEST['vpag_cod'];
    $mensaje='Modificado exitosamente';  
    $destino='paginas_index.php';
    break;
case 3:
        $sql= "delete from paginas where id_pag=".$_REQUEST['vpag_cod'];
    $mensaje='Borrado exitosamente';  
    $destino='paginas_index.php';
    break;
    case 4:
        $sql="insert into modulos(id_modulo, modu_nombre)"
            ."values((select coalesce(max(id_modulo),0)+1 from modulos),"
            ."'" . $_REQUEST['vmod_nombre'] . "')";
        $mensaje= '';
        $destino='paginas_modificar.php?vpag_cod='.$_REQUEST['vpag_cod'];
       break; 
}     
    if (consultas::ejecutar_sql($sql)){
    $_SESSION['mensaje']=$mensaje;
    header("location:$destino");
}else{
    $_SESSION['mensaje'] = 'Error.'. $sql;
    header("location:$destino");
    }

?>
