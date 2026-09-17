<!DOCTYPE html>
<html>
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <link rel="shortcut icon" type="image/x-icon" href="/siecorp/favicon.ico">
        <title>Modificar Paginas </title>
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
                                   <i class="ion ion-plus"></i>
                                   <h3 class="box-title">Modificar Paginas</h3>
                                    <div class="box-tools">
                                        <a href="paginas_index.php" class="btn btn-primary pull-right btn-sm">
                                       <i class="fa fa-arrow-left"></i></a>
                                    </div>
                              </div>
                               <form action="paginas_control.php" method="post" accept-charset="utf-8" class="form-horizontal">
                                   <div class="box-body">
                                       <?php $resultado= consultas::get_datos("select * from paginas"
                                               ." where id_pag=".$_GET['vpag_cod']) ?>
                                <input type="hidden" name="accion" value="2">
                                       <div class="form-group">
                                           <label class="col-lg-1 control-label">Pagina:</label>
                                           <div class="col-lg-6">
                                               <input type="hidden" name="vpag_cod" value="<?php echo $resultado[0]['pag_cod']?>">
                                               <input type="hidden" name="vpag_direc" value="<?php echo $resultado[0]['pag_nombre']?>">
                                               <input type="text" class="form-control" name="vpag_nombre"  value="<?php echo $resultado[0]['pag_nombre'];?>" required autofocus>       
                                           </div>
                                           </div>
                                   <div class="form-group input-group input-group-sm">
                                       <label class="col-md-2 col-lg-2 control-label">Modulo:  </label>
                                       <div class="col-md-10 col-lg-10">
                                           <div class="input-group">
                                               
                                         <?php $marcas= consultas::get_datos ("select * from modulos order by id_modulo");?>
                                          <?php $valor= consultas::get_datos ("select * from v_paginas where id_pag=".$_GET['vpag_cod']);?>
                                               <select class="form-control select2" name="vmod_cod" >
                                                   
                                                   <?php if(!empty($modulos)){
                                                       foreach ($modulos as $modulo) {?>
                                                  <option value="<?php echo $modulo['id_modulo']?>">
                                                   <?php echo $modulo['modu_nombre']?>
                                                   </option>
                                                       <?php }?>
                                                   <option selected value="<?php echo $valor[0]['id_modulo']; ?>">
                                                       <?php echo $valor [0]['modu_nombre']; ?>
                                                   </option>
                                                  <?php }else{ ?>
                                                   <option value="0">
                                                       Debe ingresar al menos un modulo...   
                                                   </option>
                                                   <?php }
                                                   ?>
                                               </select>
                                             
                                               <span class="input-group-btn">
                                                   <button class="btn btn-primary btn-flat" type="button"
                                                       data-toggle="modal" data-target="#registrar">
                                                       <i class="fa fa-plus"></i></button>
                                               </span>
                                           </div>
                                       </div>
                                   </div>
                                             <div class="form-group">
                                           <label class="col-lg-1 control-label">Direccion:</label>
                                           <div class="col-lg-6">
                                               <input type="hidden" name="vpag_direc" value="<?php echo $resultado[0]['pag_direc']?>">
                                               <input type="text" class="form-control" name="vpag_direc" value="<?php echo $resultado[0]['pag_direc'];?>" required autofocus>       
                                           </div>
                                   </div>
                          </div>
                                   <div class="box-footer">
                                       <button type="submit" class="btn btn-primary pull-right"> Registrar</button>
                                   </div>
                               </form>
                       </div>
                       
                   </div>
             
                </div>
            </div>
            </div>
                  <?php require 'menu/footer_lte.php'; ?><!--ARCHIVOS JS-->  
                  <div class="modal fade" id="registrar" role="dialog">
                      <div class="modal-dialog">
                          <div class="modal-content">
                              <div class="modal-header">
                                  <button type="button" class="close"
                                          data-dismiss="modal" arial-label="Close">X</button>
                                  <h4 class="modal-title"><strong>Registrar Modulo </strong></h4>
                              </div>
                              <form action="paginas_control.php" method="post" accept-charset="utf-8" class="form-horizontal">
                                  <div class="box-body">
                                      <div class="form-group">
                                          <input type="hidden" name="accion" value="4">
                                          <input type="text" name="vpag_cod" value="<?php echo $_GET['vpag_cod']?>">
                                          <label class="col-lg-2 control-label">Descripcion: </label>
                                          <div class="col-lg-10">
                                              <input type="text" class="form-control" name="vmod_nombre"
                                                     required="" autofocus>
                                          </div>
                                      </div>
                                  </div>
                                  <div class="box-footer">
                                      <button type="reset" data-dismiss="modal" class="btn btn-default pull-left">
                                          <i class="fa fa-close"></i> Cerrar </button>
                                          <button type="submit" class="btn btn-primary pull-right">
                                              <i class="fa fa-floppy-o"></i>Registrar</button>
                                  </div>
                              </form>
                               </div>
                          </div> 
                       </div> 
                          
         </div>                  
        <?php require 'menu/js_lte.php'; ?><!--ARCHIVOS JS-->
    </body>
        </html>