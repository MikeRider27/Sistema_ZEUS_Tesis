<!DOCTYPE html>
<html>
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <link rel="shortcut icon" type="image/x-icon" href="/siecorp/favicon.ico">
        <title>Borrar Empleado</title>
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
                           <div class=" box box-primary">
                               <div class="box-header">
                                   <i class="ion ion-trash-a"></i>
                                   <h3 class="box-title">Borrar Empleado</h3>
                                    <div class="box-tools">
                                        <a href="empleado_index.php" class="btn btn-primary pull-right">
                                       <i class="fa fa-arrow-left"></i></a>
                                    </div>
                              </div>
                               <form action="empleado_control.php" method="post" accept-charset="utf-8" class="form-horizontal">
                                   <div class="box-body">
                                       <input type="hidden" name="accion" value="3">
                                       <?php $resultado=consultas::get_datos("select * from v_empleado where id_funcionario=".$_GET['vemp_cod'])?>
                                       
                                       <div class="form-group">
                                                    <label class="col-md-2 col-lg-2 control-label">Cargo:</label>
                                                    <div class="col-md-6 col-lg-10">
                                                        <div class="input-group">
                                                            <input type="text" class="form-control" name="vcar_descri" value="<?php echo $resultado[0]['car_des'];?>" disabled>
                                                            <?php
                                                            $marcas=  consultas::get_datos("select * from cargo order"
                                                                    . " by id_cargo=".$resultado[0]['id_cargo']." desc");
                                                            ?>
                                                       
                                                        </select>
                                                        
                                                    </div>
                                                  </div>
                                                </div>
                                       <div class="form-group">
                                           <label class="col-lg-2 control-label">CI Nº:</label>
                                           <div class="col-lg-8">
                                               <input type="hidden" class="form-control" name="vemp_cod"
                                                           value="<?php echo $resultado[0]['id_funcionario']?>" required autofocus>
                                       <input type="hidden" name="vemp_ci" value="<?php echo $resultado[0]['fun_ci']?>">
                                       <input type="text" class="form-control" name="vemp_ci" value="<?php echo $resultado[0]['fun_ci'];?>" disabled >
                               
                                           </div>
                                   </div>
                                       
                                       
                                       <div class="form-group">
                                           <label class="col-lg-2 control-label">Funcinario:</label>
                                           <div class="col-lg-8">
                                                <input type="hidden" name="vemp_nomape" value="<?php echo $resultado[0]['fun_nomape']?>">
                                       <input type="text" class="form-control" name="vemp_nomape" value="<?php echo $resultado[0]['fun_nomape'];?>" disabled>      
                                           </div>
                                   </div>
                                       
                                       
                                       <div class="form-group">
                                           <label class="col-lg-2 control-label">Direccion:</label>
                                           <div class="col-lg-8">
                                                <input type="hidden" name="vemp_direccion" value="<?php echo $resultado[0]['fun_direccion']?>">
                                       <input type="text" class="form-control" name="vemp_direccion" value="<?php echo $resultado[0]['fun_direccion'];?>" disabled>      
                                           </div>
                                   </div>
                                       <div class="form-group">
                                           <label class="col-lg-2 control-label">Telefono:</label>
                                           <div class="col-lg-8">
                                                <input type="hidden" name="vemp_telefono" value="<?php echo $resultado[0]['fun_telefono']?>">
                                       <input type="text" class="form-control" name="vemp_telefono" value="<?php echo $resultado[0]['fun_telefono'];?>" disabled>      
                                           </div>
                                   </div>
                                       <div class="form-group">
                                           <label class="col-lg-2 control-label">Fecha-Nacimiento</label>
                                           <div class="col-lg-8">
                                                <input type="hidden" name="vfechanacimiento" value="<?php echo $resultado[0]['fun_fecha_nacimieto']?>">
                                       <input type="text" class="form-control" name="vfechanacimiento" value="<?php echo $resultado[0]['fun_fecha_nacimieto'];?>" disabled>      
                                           </div>
                                   </div>
                                       <div class="form-group">
                                                    <label class="col-md-2 col-lg-2 control-label">Ciudad:</label>
                                                    <div class="col-md-6 col-lg-10">
                                                        <div class="input-group">
                                                            <input type="text" class="form-control" name="vcar_descri" value="<?php echo $resultado[0]['ciu_des'];?>" disabled>
                                                            <?php
                                                            $ciudad=  consultas::get_datos("select * from ciudad order"
                                                                    . " by id_ciudad=".$resultado[0]['id_ciudad']." desc");
                                                            ?>
                                                       
                                                        </select>
                                                        
                                                    </div>
                                                  </div>
                                                </div>
                           </div>
                               <div class="box-footer">
                                   <button type="submit" class=" col-lg-1 btn btn-danger pull-right"> Borrar</button>
                                
                       </div>
                   </div>
             
                </div>
            </div>
           </div>
          </div>
                  <?php require 'menu/footer_lte.php'; ?><!--ARCHIVOS JS-->  
     </div>                  
        <?php require 'menu/js_lte.php'; ?><!--ARCHIVOS JS-->
    </body>
        </html>