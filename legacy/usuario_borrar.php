<!DOCTYPE html>
<html>
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <link rel="shortcut icon" type="image/x-icon" href="/siecorp/favicon.ico">
        <title>Borrar Usuarios</title>
        <!-- Tell the browser to be responsive to screen width -->
        <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">

        <?php 
        session_start();/*Reanudar sesion*/
        require 'menu/css_lte.ctp'; ?><!--ARCHIVOS CSS-->

    </head>
    <body class="hold-transition skin-blue sidebar-mini">
        <div class="wrapper">
            <?php require 'menu/header_lte.ctp'; ?><!--CABECERA PRINCIPAL-->
            <?php require 'menu/toolbar_lte.ctp';?><!--MENU PRINCIPAL-->
            <div class="content-wrapper">
                
                <div class="content">
                   <!FILA-!>
                   <div class="row">
                       <div class="col-lg-12 col-md-12 col-xs-12">
                           <div class=" box box-primary">
                               <div class="box-header">
                                   <i class="ion ion-trash-a"></i>
                                   <h3 class="box-title">Borrar Usuario</h3>
                                    <div class="box-tools">
                                        <a href="usuario_index.php" class="btn btn-primary pull-right">
                                       <i class="fa fa-arrow-left"></i></a>
                                    </div>
                              </div>
                               <form action="usuario_control.php" method="post" accept-charset="utf-8" class="form-horizontal">
                                   <div class="box-body">
                                       <input type="hidden" name="accion" value="3">
                                          <input type="hidden" name="accion" value="3">
                                       <?php $resultado=consultas::get_datos("select * from v_usuarios where usu_cod=".$_GET['usu_cod'])?>
                                       <div class="form-group">
                                           <label class="col-lg-2 control-label">Nombre:</label>
                                           <div class="col-lg-8">
                                       <input type="hidden" name="vusu_cod" value="<?php echo $resultado[0]['usu_cod']?>">
                                       <input type="text" class="form-control" name="vemp_nombre" value="<?php echo $resultado[0]['emp_nombre'];?>" disabled >
                               
                                           </div>
                                     </div>
                                             <input type="hidden" name="accion" value="3">
                                       <?php $resultado=consultas::get_datos("select * from v_usuarios where usu_cod=".$_GET['usu_cod'])?>
                                       <div class="form-group">
                                           <label class="col-lg-2 control-label">Apellido:</label>
                                           <div class="col-lg-8">
                                       <input type="hidden" name="vusu_cod" value="<?php echo $resultado[0]['usu_cod']?>">
                                       <input type="text" class="form-control" name="vemp_apellido" value="<?php echo $resultado[0]['emp_apellido'];?>" disabled >
                               
                                           </div>
                                   </div>
                                       <?php $resultado=consultas::get_datos("select * from v_usuarios where usu_cod=".$_GET['usu_cod'])?>
                                       <div class="form-group">
                                           <label class="col-lg-2 control-label">Nick:</label>
                                           <div class="col-lg-8">
                                       <input type="hidden" name="vusu_cod" value="<?php echo $resultado[0]['usu_cod']?>">
                                       <input type="text" class="form-control" name="vusu_nick" value="<?php echo $resultado[0]['usu_nick'];?>" disabled >
                               
                                           </div>
                                   </div>
                                       
                                        <div class="form-group input-group input-group-sm">
                                       <label class="col-md-2 col-lg-2 control-label">Cargo:  </label>
                                       <div class="col-md-10 col-lg-10">
                                           <div class="input-group" >
                                               
                                          <?php $cargos= consultas::get_datos("select * from v_usuarios order by car_cod=".$resultado[0]['car_cod']."desc");
                                          ?>
                                               <select class="form-control select2" name="vcar_cod" disabled>
                                                   
                                                   <?php if(!empty($cargos)){
                                                       foreach ($cargos as $cargo) {?>
                                                  <option value="<?php echo $cargo['car_cod']?>">
                                                   <?php echo $cargo['car_descri']?>
                                                   </option>
                                                       <?php }
                                                   }else{ ?>
                                                   <option value="0">
                                                       Debe ingresar al menos una marca   
                                                   </option>
                                                   <?php }
                                                   ?>
                                               </select>
                                             
                                           </div>
                                       </div>
                                   </div>
                                       
                                       
                                    <div class="box-footer">
                                        <a href="usuario_index.php" class="col-lg-1 btn btn-primary pull-right">
                                        Cancelar</a>
                                    </div>
                               <div class="box-footer">
                                   <button type="submit" class=" col-lg-1 btn btn-danger pull-right"> Borrar</button>
                                
                       </div>
                   </div>
             
                </div>
            </div>
                  <?php require 'menu/footer_lte.ctp'; ?><!--ARCHIVOS JS-->  
     </div>                  
        <?php require 'menu/js_lte.ctp'; ?><!--ARCHIVOS JS-->
    </body>
        </html>