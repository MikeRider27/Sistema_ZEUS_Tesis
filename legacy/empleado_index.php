<!DOCTYPE html>
<html>
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <link rel="shortcut icon" type="image/x-icon" href="/siecorp/favicon.ico">
        <title>FUNCIONARIO</title>
        <!-- Tell the browser to be responsive to screen width -->
        <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">

        <?php 
        session_start();/*Reanudar sesion*/
        require 'menu/css_lte.php'; ?><!--ARCHIVOS CSS-->

    </head>
    <body class="hold-transition skin-blue sidebar-mini">
        <div class="wrapper">
            <?php require 'menu/header_lte.php'; ?><!--CABECERA PRINCIPAL-->
            <?php require 'menu/toolbar_lte.php';?><!--MENU PRINCIPAL-->
            <div class="content-wrapper">
                
                <div class="content">
                   <!FILA-!>
                   <div class="row">
                       
                       <div class="col-lg-12 col-md-12 col-xs-12">
                           <?php if(!empty($_SESSION['mensaje'])){?>
                           <div class="alert alert-info" role="alert" id="mensaje">
                               <span class="glyphicon glyphicon-exclamation-sign"></span>
                               <?php echo $_SESSION['mensaje'];
                               $_SESSION['mensaje']=''; ?>
                           </div>
                           <?php } ?>
                           <div class=" box box-primary">
                               <div class="box-header">
                                   <i class="ion ion-clipboard"></i>
                                   <h3 class="box-title">Funcionario</h3>
                                    <div class="box-tools">
                                   <a href="empleado_agregar.php" class="btn btn-primary pull-right btn-sm">
                                       <i class="fa fa-plus"></i></a>
                                       <a href="empleado_imprimir.php" target="_blank" class="btn btn-primary pull-right btn-sm">
                                       <i class="fa fa-print"></i></a>
                                    </div>
                               </div>
                               <div class="box-body no-padding">
                                   <div class="row">
                                       <div class="col-md-12 col-xs-12 col-lg-12">
                                            <form action="empleado_index.php" method="post" accept-charset="utf-8" class="form-horizontal">
                                                    <div class="box-body">
                                                        <div class="form-group">
                                                            <div class="col-md-12 col-xs-12 col-lg-12">
                                                                <div class="input-group custom-search-form">
                                                                    <input type="search" class="form-control"
                                                                           name="buscar" placeholder="Buscar..." autofocus/>
                                                                    <span class="input-group-btn">
                                                                        <button type="submit" class="btn btn-primary btn-flat"
                                                                                data-title="Buscar" data-placement="botton"
                                                                                rel="tooltip"><span class="fa fa-search"></span></button>
                                                                    </span>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                        
                                                </form>
                                           <?php 
                                            $valor='';
                                                if(isset($_REQUEST['buscar'])){
                                                    $valor=$_REQUEST['buscar'];
                                                }
                                                $empleado = consultas::get_datos("select * from v_empleado where (id_funcionario||trim(upper(fun_ci))) "
                                                        . "like trim(upper ('%".$valor."%')) order by id_funcionario");
                                               
                                         
                                           if(!empty($empleado)){ ?>
                                           <div id=" no-more-tables">
                                               <table class="col-md-12 table-bordered table-striped table-condensed cf">
                                                   <thead class="cf">
                                                       <tr>
                                                           <th>
                                                                Cargo
                                                           </th>
                                                           <th> CI Nº </th>
                                                           <th>
                                                                Empleado
                                                           </th>
                                                            <th >
                                                                Direccion
                                                           </th>
                                                           <th >
                                                                Telefono
                                                           </th>
                                                           <th >
                                                                Fecha-Nacimiento
                                                           </th>
                                                           <th >
                                                                Ciudad
                                                           </th>
                                                            <th >
                                                                Acciones
                                                           </th>
                                                           
                                                           
                                                       </tr>
                                                   </thead>
                                                   <tbody>
                                                       <?php foreach ($empleado as $empleados): ?>
                                                       <tr>
                                                           <td data title="empleados"><?php echo $empleados['car_des'] ;?> </td>
                                                           <td data title="empleados"><?php echo $empleados['fun_ci'] ;?> </td>
                                                           <td data title="empleados"><?php echo $empleados['fun_nomape'] ;?> </td>
                                                           <td data title="empleados"><?php echo $empleados['fun_direccion'] ;?> </td>
                                                           <td data title="empleados"><?php echo $empleados['fun_telefono'] ;?> </td>
                                                           <td data title="empleados"><?php echo $empleados['fun_fecha_nacimieto'] ;?> </td>
                                                           <td data title="empleados"><?php echo $empleados['ciu_des'] ;?> </td>
                                                           <td data title="Acciones" >
                                                               <a href="empleado_modificar.php?vemp_cod=<?php echo $empleados['id_funcionario'];?>" class="btn btn-xs btn-primary" role="button" 
                                                                   data title="Editar" data-placement="top" rel="tooltip">
                                                                   <span class="glyphicon glyphicon-pencil"></span>
                                                               </a>
                                                               <a href="empleado_borrar.php?vemp_cod=<?php echo $empleados['id_funcionario']; ?>" class="btn btn-xs btn-danger " role="button" 
                                                                  data title="Borrar" data-placement="top" rel="tooltip">
                                                                   <span class="glyphicon glyphicon-trash "></span>
                                                               </a>
                                                               
                                                           </td>
                                                       </tr>
                                                       <?php endforeach ?>
                                                   </tbody>
                                                     
                                               </table>
                                           </div>
                                           <?php }else{ ?>
                                           <div class="alert alert-info flat">
                                               <span class="glyphicon glyphicon-info-sign"></span>
                                               No se ha registrado empleado...
                                           
                                           <?php }?>
                                       </div>
                                   </div>
                               </div>
                           </div>
                       </div>
                   </div>
             
                </div>
            </div>
                  <?php require 'menu/footer_lte.php'; ?><!--ARCHIVOS JS-->  
     </div>                  
        <?php require 'menu/js_lte.php'; ?><!--ARCHIVOS JS-->
        <script>
            $("#mensaje").delay(4000).slideUp(200, function(){
                $(this).alert('close');
            });
            </script>
    </body>
</html>
