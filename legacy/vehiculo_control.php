<?php 
require'clases/conexion.php';


session_start();
switch ($_REQUEST['accion']){
    case 1:
        if (!empty(consultas::get_datos("select * from vehiculo where veh_chasis='".$_REQUEST['vraz']."'"))) {
            $sql="select * from vehiculo";
            $mensaje= 'Ya existe un vehiculo con ese chasis:';
        }else {
          $sql = "INSERT INTO public.vehiculo(id_vehiculo,
              id_color,
              veh_amo,
              veh_chapa, 
              veh_chasis, 
              id_seguro, 
            id_modelo,
            id_marca,
            id_tipvehiculo)
    VALUES ((select coalesce (max(id_vehiculo),0)+1 from vehiculo)," 
                  . $_REQUEST['vcol'] . ","
                  . "'" . $_REQUEST['vao'] . "',"
                  . "'" . $_REQUEST['vraz'] . "',"
                  . "'" . $_REQUEST['vruc'] . "',"
                  . "" . $_REQUEST['vseg'] . ","
                  . "" . $_REQUEST['mar'] . ","
                  . "" . $_REQUEST['vmod'] . ","
                  . "" . $_REQUEST['vtip'] . ");
                      INSERT INTO public.det_modelo(
            id_modelo, id_marca, id_tipvehiculo)
    VALUES (".$_REQUEST['mar'] . ","
                  . "" . $_REQUEST['vmod'] . ","
                  . "" . $_REQUEST['vtip'] . ");";
     $mensaje = 'Guardado Exitosamente';
        $destino = 'vehiculo_index.php';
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
