<!DOCTYPE html>
<html>
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <link rel="shortcut icon" type="image/x-icon" href="/Lp3/favicon.ico">
        <title>Pedido</title>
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
                    <div class="row">
                        <div class="col-lg-12 col-md-12 col-xs-12">
                            <div class="box box-primary">
                                <div class="box-header">
                                    <i class="fa fa-clipboard"></i>
                                    <h3 class="box-title">Modificar  Timbrado</h3>
                                    <a href="timbrado_index.php" class="btn btn-primary btn-flat pull-right">
                                        <span class="fa fa-arrow-left"></span>
                                    </a>
                                </div>
                                <form action="timbrado_control.php" method="post" accept-charset="utf-8" class="form-horizontal">
                                   <div class="box-body">
                                       <input type="hidden" name="accion" value="2">
                                       <?php $resultado=consultas::get_datos("select * from timbrado where id_timbrado=".$_GET['vprv_cod'])?>
                                       <div class="form-group">
                                           <label class="col-lg-2 control-label">Numero</label>
                                           <div class="col-lg-8">
                                       <input type="hidden" name="vprv_cod" value="<?php echo $resultado[0]['id_timbrado']?>">
                                       <input type="text" class="form-control" name="vprv_razonsocial" value="<?php echo $resultado[0]['tim_numero'];?>" required autofocus>
                               
                                           </div>
                                   </div>
                                       <div class="form-group">
                                            <label class="col-lg-2 control-label">R.U.V. Nº</label>
                                           <div class="col-lg-8">
                                                <input type="hidden" name="vprv_ruv" value="<?php echo $resultado[0]['prv_ruv']?>">
                                       <input type="text" class="form-control" name="vprv_ruv" value="<?php echo $resultado[0]['prv_ruv'];?>" required autofocus>
                                                     
                                           </div>
                                   </div>
                                        <div class="form-group">
                                           <label class="col-lg-2 control-label">Direccion</label>
                                           <div class="col-lg-8">
                                                <input type="hidden" name="vprv_direccin" value="<?php echo $resultado[0]['prv_direccion']?>">
                                       <input type="text" class="form-control" name="vprv_direccion" value="<?php echo $resultado[0]['prv_direccion'];?>" required autofocus>    
                                           </div>
                                   </div> <div class="form-group">
                                           <label class="col-lg-2 control-label">Telefono</label>
                                           <div class="col-lg-8">
                                                <input type="hidden" name="vprv_telefono" value="<?php echo $resultado[0]['prv_telefono']?>">
                                       <input type="text" class="form-control" name="vprv_telefono" value="<?php echo $resultado[0]['prv_telefono'];?>" required autofocus>      
                                           </div>
                                   </div>
                                       
                                        
                           </div>
                                   <div class="box-footer">
                                       <button type="submit" class="btn btn-primary pull-right">Modificar</button>
                                   </div>
                               </form>    
                                           
                                        
                                    </div>
                                  
                                        
                                    </div>
                                    <div class="box-footer">
                                        <button type="submit" class="btn btn-primary pull-right">
                                            <i class="fa fa-floppy-o"> Registrar</i>
                                        </button>
                                    </div>
                                </form>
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


