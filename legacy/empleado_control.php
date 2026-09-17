<?php 
require'clases/conexion.php';


session_start();
switch ($_REQUEST['accion']){
    case 1:
        if (!empty(consultas::get_datos("select * from funcionario where fun_ci='".$_REQUEST['vemp_ci']."'"))) {
            $sql="select * from funcionario";
            $mensaje= 'Ya existe un funcionario con esa C.I:'.$_REQUEST['vemp_ci'];
        }else {
        $sql = "insert into funcionario (id_funcionario, fun_ci, fun_nombre, fun_apellido, fun_direccion, fun_telefono,fun_fecha_nacimieto, id_cargo,id_ciudad)"
            . "values ((select coalesce(max(id_funcionario),0)+1 from funcionario ), ".$_REQUEST['vemp_ci'].",'".$_REQUEST['vemp_nombre']."',"
            . "'".$_REQUEST['vemp_apellido']."','".$_REQUEST['vemp_direccion']."','".$_REQUEST['vemp_telefono']."','".$_REQUEST['vfechanacimiento']
                ."','".$_REQUEST['vcar_cod']."',".$_REQUEST['vciu_cod'].")";
        $mensaje= 'Guardado Exitosamente';
        $destino='empleado_index.php';
    }
        break;
 case 2:
        $sql= "update funcionario set fun_ci=".$_REQUEST['vemp_ci'].", fun_nombre='".$_REQUEST['vemp_nombre']
         ."', fun_apellido='".$_REQUEST['vemp_apellido']."', fun_direccion='".$_REQUEST['vemp_direccion']
         ."', fun_telefono='".$_REQUEST['vemp_telefono']."', fun_fecha_nacimieto='".$_REQUEST['vfechanacimiento']
         ."', id_cargo='".$_REQUEST['vcar_cod']."', id_ciudad=".$_REQUEST['vciu_cod']
         . " where id_funcionario = ".$_REQUEST['vemp_cod'];
    $mensaje='Modificado exitosamente';  
    $destino='empleado_index.php';
    break;
case 3:
        $sql= "delete from funcionario where id_funcionario=".$_REQUEST['vemp_cod'];
    $mensaje='Borrado exitosamente';  
    $destino='empleado_index.php';
    break;
    case 4:
        $sql="insert into cargo(id_cargo, car_des)"
            ."values((select coalesce(max(id_cargo),0)+1 from cargo),"
            ."'" . $_REQUEST['vcar_descri'] . "')";
        $mensaje= '';
        $destino='empleado_agregar.php';
        $_SESSION['descri']= $_REQUEST['vart_descri'];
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
