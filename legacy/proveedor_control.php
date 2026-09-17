<?php 
require'clases/conexion.php';


session_start();
switch ($_REQUEST['accion']){
    
    case 1:
        if (!empty(consultas::get_datos("select * from proveedor where prov_ruc='".$_REQUEST['vruc']."'"))) {
            $sql="select * from proveedor";
            $mensaje= 'Ya existe un proveedor con el RUV:'.$_REQUEST['vruc'];
        }else {
        $sql = "insert into proveedor (id_proveedor, prov_razon_social, prov_ruc, prov_digito, prov_direccion, prov_telefono, id_ciudad) "
                . "values ((select coalesce(max(id_proveedor),0)+1 from proveedor), '".$_REQUEST['vraz']."','".$_REQUEST['vruc'].
                "',(SELECT digito_veri('".$_REQUEST['vruc']."')),"
        . "'".$_REQUEST['vdir']."','".$_REQUEST['vtel']."','".$_REQUEST['vciu']."')";
        $mensaje= 'Guardado Exitosamente';
        }
    break;
        
    case 2:
        $sql= "update proveedor set prov_razon_social=' ".$_REQUEST['vraz']."', prov_ruc='".$_REQUEST['vruc']."', "
            . "prov_digito=(SELECT digito_veri('".$_REQUEST['vruc']."')),"
            . " prov_direccion='".$_REQUEST['vdir']."', prov_telefono='".$_REQUEST['vtel']."', id_ciudad='".$_REQUEST['vciu'].
            "' where id_proveedor = ".$_REQUEST['vprv_cod'];
    $mensaje='Modificado exitosamente';  
    break;
    case 3:
        $sql= "delete from proveedores where prv_cod='".$_REQUEST['vprv_cod']."'";
        $mensaje='Borrado Exitosamente';
        break;
}
    if (consultas::ejecutar_sql($sql)){
    $_SESSION['mensaje']=$mensaje;
    header("location:proveedor_index.php");
}else{
    $_SESSION['mensaje'] = 'Error.'. $sql;
    header("location:proveedor_index.php");
    }

?>
