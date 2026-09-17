<!DOCTYPE html>
<html>
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <link rel="shortcut icon" type="image/x-icon" href="/siecorp/favicon.ico">
        <title>Borrar Paginas</title>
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
                                   <h3 class="box-title">Borrar Pagina</h3>
                                    <div class="box-tools">
                                        <a href="paginas_index.php" class="btn btn-primary pull-right">
                                       <i class="fa fa-arrow-left"></i></a>
                                    </div>
                              </div>
                               <form action="paginas_control.php" method="post" accept-charset="utf-8" class="form-horizontal">
                                   <div class="box-body">
                                       <input type="hidden" name="accion" value="3">
                                       <?php $resultado=consultas::get_datos("select * from paginas where id_pag=".$_GET['vpag_cod'])?>
                                       <div class="form-group">
                                           <label class="col-lg-2 control-label">Articulo:</label>
                                           <div class="col-lg-8">
                                       <input type="hidden" name="vpag_cod" value="<?php echo $resultado[0]['id_pag']?>">
                                       <input type="text" class="form-control" name="vpag_direc" value="<?php echo $resultado[0]['pag_direc'];?>" disabled >
                               
                                           </div>
                                   </div>
                                        <div class="form-group input-group input-group-sm">
                                       <label class="col-md-2 col-lg-2 control-label">Modulos:  </label>
                                       <div class="col-md-10 col-lg-10">
                                           <div class="input-group" >
                                               
                                          <?php $marcas= consultas::get_datos ("select * from modulos order by id_modulo");?>
                                          <?php $valor= consultas::get_datos ("select * from v_paginas where id_pag=".$_GET['vpag_cod']);?>
                                               <select class="form-control select2" name="vmod_cod" disabled>
                                                   
                                                   <?php if(!empty($modulos)){
                                                       foreach ($modulos as $modulo) {?>
                                                  <option value="<?php echo $modulo['id_modulo']?>">
                                                   <?php echo $modulo['modu_nombre']?>
                                                   </option>
                                                       <?php }?>
                                                   <option selected value="<?php echo $valor[0]['pag_cod']; ?>">
                                                       <?php echo $valor [0]['modu_nombre']; ?>
                                                   </option>
                                                  <?php }else{ ?>
                                                   <option value="0">
                                                       Debe ingresar al menos un modulo...   
                                                   </option>
                                                   <?php }
                                                   ?>
                                               </select>
                                             
                                           </div>
                                       </div>
                                   </div>
                                        <div class="form-group">
                                           <label class="col-lg-2 control-label">Direccion:</label>
                                           <div class="col-lg-8">
                                                <input type="hidden" name="vpag_direc" value="<?php echo $resultado[0]['pag_direc']?>">
                                                <input type="text" class="form-control" name="vpag_direc" value="<?php echo $resultado[0]['pag_direc'];?>" disabled>
                                                     
                                           </div>
                                   </div>
                                </div>
                                    <div class="box-footer">
                                        <a href="paginas_index.php" class="col-lg-1 btn btn-primary pull-right">
                                        Cancelar</a>
                                    </div>
                               <div class="box-footer">
                                   <button type="submit" class=" col-lg-1 btn btn-danger pull-right"> Borrar</button>
                                
                       </div>
                   </div>
             
                </div>
            </div></div></div>
                  <?php require 'menu/footer_lte.php'; ?><!--ARCHIVOS JS-->  
     </div>                  
        <?php require 'menu/js_lte.php'; ?><!--ARCHIVOS JS-->
    </body>
        </html>