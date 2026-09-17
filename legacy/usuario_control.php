<?php 
require'clases/conexion.php';


session_start();
switch ($_REQUEST['accion']){
    case 1:
        if (!empty(consultas::get_datos("select * from usuario where usu_nick='".$_REQUEST['vusu_nick']."' or id_funcionario='".$_REQUEST['vemp_cod']."'"))) {
            $sql="select * from usuario";
            $mensaje= 'Ya existe un usuario usando ese nick:';
        }else {
        $sql = "INSERT INTO public.usuario(
            id_usu, usu_nick, usu_clave, id_funcionario, id_grupo, id_sucursal, 
            id_estado)"
            . "values ((select coalesce(max(id_usu),0)+1 from usuario ),' "
                .$_REQUEST['vusu_nick']."', md5 ('".$_REQUEST['vusu_clave']."'),".$_REQUEST['vemp_cod'].",".$_REQUEST['vgru_cod'].",".$_REQUEST['vsuc_cod'].",1)";
        $mensaje= 'Guardado Exitosamente';
        $destino='usuario_index.php';
       }
    break;
 case 2:
        $sql= "update empleado set emp_ci=".$_REQUEST['vemp_ci'].", emp_nombre='".$_REQUEST['vemp_nombre']
         ."', emp_apellido='".$_REQUEST['vemp_apellido']."', emp_direccion='".$_REQUEST['vemp_direccion']
         ."', emp_telefono='".$_REQUEST['vemp_telefono']."', car_cod=".$_REQUEST['vcar_cod']
         . " where emp_cod = ".$_REQUEST['vemp_cod'];
    $mensaje='Modificado exitosamente';  
    $destino='usuario_index.php';
    break;
case 3:
        $sql= "delete from usuarios where usu_cod=".$_REQUEST['vusu_cod'];
    $mensaje='Borrado exitosamente';  
    $destino='usuario_index.php';
    break;
   case 4:
        $sql = "insert into empleado (emp_cod, emp_ci, emp_nombre, emp_apellido, emp_direccion, emp_telefono, car_cod)"
            . "values ((select coalesce(max(emp_cod),0)+1 from empleado ), ".$_REQUEST['vemp_ci'].",'".$_REQUEST['vemp_nombre']."',"
            . "'".$_REQUEST['vemp_apellido']."','".$_REQUEST['vemp_direccion']."','".$_REQUEST['vemp_telefono']."',".$_REQUEST['vcar_cod'].")";
        $mensaje= 'Guardado Exitosamente';
        $destino='usuario_index.php';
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
