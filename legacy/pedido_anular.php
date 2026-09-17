<!DOCTYPE html>
<html>
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <link rel="shortcut icon" type="image/x-icon" href="/siecorp/favicon.ico">
        <title> ANULAR PEDIDO </title>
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
                                   <h3 class="box-title">Anular pedido</h3>
                                    <div class="box-tools">
                                        <a href="pedido_index.php" class="btn btn-primary pull-right">
                                       <i class="fa fa-arrow-left"></i></a>
                                    </div>
                              </div>
                               <form action="pedido_control.php" method="post" accept-charset="utf-8" class="form-horizontal">
                                   <div class="box-body">
                                       <input type="hidden" name="accion" value="10">
                                       <?php $resultado=consultas::get_datos("select * from pedidoventas_cab where cod_ped=".$_GET['vcod_ped'])?>
                                   </div>
                                   
                                     <div class="form-group">
                                         <label class="col-lg-10 control-label"><h3 style="text-align:center">¿Desea anular el pedido?</h3></label>
                                           <div class="col-lg-8">
                                                <input type="hidden" name="vestado" value="<?php echo $resultado[0]['estado']?>">
                                                <input type="hidden" class="form-control" name="vestado" value="<?php echo $resultado[0]['estado'];?>"  disabled="">
                                                     
                                          
                                           
                                           </div>
                                   </div>
                                 
                       <form action="pedido_control.php" method="Post" accept-charset="utf-8" class="form-horizontal">
                                    <input type="hidden" name="accion" value="10">
                                    <input type="hidden" name="vcod_ped" value="<?php echo $resultado[0]['cod_ped']?>">
                            <div class="box-footer">
                                   <div class="box-tools">
                                        <a href="pedidoventa_index.php" class="btn btn-primary pull-right">Cancelar
                                       <i class="fa fa-arrow-primary"></i></a>
                                    </div>
                              
                                        <div class="box-footer">
                                       <button type="submit" class="btn btn-danger pull-right"> Anular </button>
                                   </div>
                                       </div>
                       </form>    </form>
                   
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