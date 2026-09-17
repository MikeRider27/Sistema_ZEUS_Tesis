<!DOCTYPE html>
<html>
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <link rel="shortcut icon" type="image/x-icon" href="lp3/favicon.ico">
        <title>MODULOS REPORTE</title>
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
                    <div class="row">
                        <div class="col-lg-12 col-md-12 col-xs-12">
                            <div class="box box-primary">
                                <div class="box-header">
                                    <i class="ion ion-clipboard"></i>
                                    <h3 class="box-title">Reporte de Modulos</h3>    
                                </div>                               
                                <div class="box-body no-padding">                                   
                                    <div class="row">                                        
                                        <div class="col-lg-12 col-md-12 col-xs-12">
                                                           <?php $opcion='2';
                                                           if(isset($_GET['opcion'])){
                                                               $opcion=$_GET['opcion'];
                                                           }?>                                            
                                            <form action="modulos_imprimir.php" method="get" accept-charset="utf-8" class="form-horizontal">
                                                <input type="hidden" value="<?php echo $opcion;?>" name="opcion"/>
                                                <div class="box-body">
                                                    <div class="col-md-4">
                                                    <div class="panel panel-primary">
                                                        <div class="panel-heading">
                                                        <strong>Opciones</strong>    
                                                        </div>
                                                        <div class="panel-body">
                                                            <div class="list-group">
                                                                <a href="modulos_rpt.php?opcion=1" class="list-group-item">Por Codigo</a>
                                                                <a href="modulos_rpt.php?opcion=2" class="list-group-item">Por Descripcion</a>
                                                            </div>
                                                        </div>
                                                        
                                                    </div>
                                                    </div>
                                                    <div class="col-md-8">
                                                    <div class="panel panel-primary">
                                                        <div class="panel-heading">
                                                        <strong>Filtros</strong>    
                                                        </div>
                                                        <div class="panel-body">
                                                           <?php 
                                                           $modulos=consultas::get_datos("select * from modulos order by mod_cod");
                                                           ?>                                                            
                                                           <div class="form-group">
                                                               <label class="col-md-2 control-label">Desde:</label>
                                                               <div class="col-md-6">
                                                           <select class="form-control select2" name="vdesde">
                                                               <?php if (!empty($modulos)) {
                                                                       foreach ($modulos as $modulo) { ?>
                                                               <option value="<?php if($opcion==='1'){ 
                                                               echo $modulo['mod_cod'];}
                                                               else{ echo $modulo['mod_nombre'];}
                                                               ?>">
                                                               <?php if($opcion=='1'){ 
                                                               echo $modulo['mod_cod'];}else{
                                                               echo $modulo['mod_nombre'];    
                                                               }?>
                                                               </option>
                                                                 <?php }                                                                                                                
                                                               } ?>                                                     
                                                           </select>
                                                               </div>
                                                           </div>
                                                           <div class="form-group">
                                                               <label class="col-md-2 control-label">Hasta:</label>
                                                               <div class="col-md-6">
                                                           <select class="form-control select2" name="vhasta">
                                                               <?php if (!empty($modulos)) {
                                                                       foreach ($modulos as $modulo) { ?>
                                                               <option value="<?php if($opcion==='1'){ 
                                                               echo $modulo['mod_cod'];}
                                                               else{ echo $modulo['mod_nombre'];}
                                                               ?>">
                                                               <?php if($opcion=='1'){ 
                                                               echo $modulo['mod_cod'];}else{
                                                               echo $modulo['mod_nombre'];    
                                                               }?>
                                                               </option>
                                                                 <?php }                                                                                                                
                                                               } ?>                                                     
                                                           </select>
                                                               </div>
                                                           </div>
                                                        </div>
                                                    </div>    
                                                    </div>
                                                </div>
                                                <div class="box-footer">
                                                    <button type="submit" class="btn btn-primary pull-right">
                                                        <i class="fa fa-print"></i> Listar</button>
                                                </div>
                                            </form>                                                                                 
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>           
            </div>
                  <?php require 'menu/footer_lte.ctp'; ?><!--PIE DE PAGINA-->                     
        </div>                          
        <?php require 'menu/js_lte.ctp'; ?><!--ARCHIVOS JS-->
    </body>
</html>


