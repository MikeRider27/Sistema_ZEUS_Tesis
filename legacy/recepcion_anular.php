<!DOCTYPE html>
<html>
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <link rel="shortcut icon" type="image/x-icon" href="/siecorp/favicon.ico">
        <title> ANULAR Recepcion </title>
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
                                   <i class="ion ion-edit"></i>
                                   <h3 class="box-title">Anular Recepcion</h3>
                                    <div class="box-tools">
                                        <a href="recepcion_index.php" class="btn btn-primary pull-right">
                                       <i class="fa fa-arrow-left"></i></a>
                                    </div>
                              </div>
                               <form action="recepcion_control.php" method="post" accept-charset="utf-8" class="form-horizontal">
                                   <div class="box-body">
                                       <input type="hidden" name="accion" value="2">
                                       <?php $resultado=consultas::get_datos("select * from vrecep where id_recepcion=".$_GET['vcod_ped'])?>
                                   </div>
                                   </div>
                                     <div class="form-group">
                                         <label class="col-lg-10 control-label"><h3 style="text-align:center">¿Desea anular la recepcion?</h3></label>
                                           <div class="col-lg-8">
                                                <input type="hidden" name="vestado" value="<?php echo $resultado[0]['id_estado']?>">
                                                <input type="hidden" class="form-control" name="vestado" value="<?php echo $resultado[0]['id_estado'];?>"  disabled="">
                                                     
                                          
                                           
                                           </div>
                                   </div>
                                   </div>
                       <form action="recepcion_control.php" method="Post" accept-charset="utf-8" class="form-horizontal">
                                    <input type="hidden" name="accion" value="2">
                                    <input type="hidden" name="vcod_ped" value="<?php echo $resultado[0]['id_recepcion']?>">
                            <div class="box-footer">
                                   <div class="box-tools">
                                       <a href="recepcion_index.php" class="btn btn-primary pull-right">Cancelar
                                       <i class="fa fa-arrow-primary"></i></a>
                                    </div>
                              
                                        <div class="box-footer">
                                       <button type="submit" class="btn btn-danger pull-right"> Anular </button>
                                   </div>
                                       </div>
                       </form>
                       </div>
                        </form>
                               
                       </div>
                   </div>
             
                </div>
            </div>
                  <?php require 'menu/footer_lte.php'; ?><!--ARCHIVOS JS-->  
     </div>                  
        <?php require 'menu/js_lte.php'; ?><!--ARCHIVOS JS-->
    </body>
        </html>