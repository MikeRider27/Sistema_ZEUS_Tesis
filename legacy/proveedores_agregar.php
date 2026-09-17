<!DOCTYPE html>
<html>
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <link rel="shortcut icon" type="image/x-icon" href="/siecorp/favicon.ico">
        <title>Proveedor</title>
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
                <!--CONTENEDOR PRINCIPAL-->
                <div class="content">
                    <!--FILA-->
                    <div class="row">
                        <div class="col-log-12 col-md-12 col-xs-12">
                            <div class="box box-primary">
                                <div class="box-header">
                                    <i class="ion ion-plus"></i>
                                    <h3 class="box-title">Agregar Proveedores</h3>
                                    <div class="box-tools">
                                        <a href="proveedores_index.php" class="btn btn-primary pull-right btn-sm">
                                           <i class="fa fa-arrow-left"></i></a>
                                        
                                    </div><!--/.box-header-->
                                    <form action="proveedores_control.php" method="post" accept-charset="utf-8" class="form-horizontal">
                                        <div class="box-body">
                                          <input type="hidden" name="accion" value="1">
                                            <div class="form-group">
                                              
                                                <label class="col-lg-1 control-label">Razon Social</label>
                                                <div class="col-lg-12">
                                                    <input type="text" class="form-control" name="vprv_razonsocial" required autofocus>
                                                </div>
                                                <input type="hidden" name="accion" value="1">   
                                                <label class="col-lg-1 control-label">R.U.V.</label>
                                                <div class="col-lg-12">
                                                    <input type="text" class="form-control" name="vprv_ruv" required autofocus>
                                                </div>
                                                   
                                                <label class="col-lg-1 control-label">Direccion</label>
                                                <div class="col-lg-12">
                                                    <input type="text" class="form-control" name="vprv_direccion" required autofocus>
                                                </div>
                                                  
                                                <label class="col-lg-1 control-label">Telefono</label>
                                                <div class="col-lg-12">
                                                    <input type="text" class="form-control" name="vprv_telefono" required autofocus>
                                                </div>
                                            </div>
                                             
                                        </div>
                                        <div class="box-footer">
                                            <button type="submit" class="btn btn-primary pull-right">Registrar</button>
                                            
                                        </div>
                                    </form>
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
</html